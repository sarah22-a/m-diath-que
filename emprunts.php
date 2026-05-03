<?php
$pageTitle = 'Emprunts';
require_once 'db.php';

if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin','bibliothecaire'], true)) {
    header('Location: login.php');
    exit;
}

$flash = '';

// Retour d'un emprunt
if (isset($_GET['retour'])) {
    $id_emprunt = (int)$_GET['retour'];

    try {
        $pdo->beginTransaction();

        $sql = "SELECT id_document FROM emprunt
                WHERE id = :id AND statut = 'en_cours'
                FOR UPDATE";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_emprunt]);
        $row = $stmt->fetch();

        if ($row) {
            $id_document = (int)$row['id_document'];

            $sql = "UPDATE emprunt
                    SET statut = 'retourne',
                        date_retour_effective = CURDATE()
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id_emprunt]);

            $sql = "UPDATE document SET disponible = 1 WHERE id = :id_document";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id_document' => $id_document]);

            $pdo->commit();
            $flash = 'Retour enregistré avec succès.';
        } else {
            $pdo->rollBack();
            $flash = 'Emprunt introuvable ou déjà retourné.';
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $flash = 'Erreur lors du retour : ' . $e->getMessage();
    }
}

// Sélections pour formulaire
$adhs = $pdo->query("SELECT id, nom, prenom FROM adherent ORDER BY nom, prenom")->fetchAll();
$docsDispo = $pdo->query("SELECT id, titre FROM document WHERE disponible = 1 ORDER BY titre")->fetchAll();

// Création d'emprunt
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_adherent = (int)($_POST['id_adherent'] ?? 0);
    $id_document = (int)($_POST['id_document'] ?? 0);
    $date_retour_prevue = $_POST['date_retour_prevue'] ?? '';

    if ($id_adherent && $id_document && $date_retour_prevue) {
        $pdo->beginTransaction();
        try {
            $sql = "INSERT INTO emprunt (id_adherent, id_document, date_retour_prevue)
                    VALUES (:id_adherent, :id_document, :date_retour_prevue)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id_adherent' => $id_adherent,
                'id_document' => $id_document,
                'date_retour_prevue' => $date_retour_prevue
            ]);

            $sql = "UPDATE document SET disponible = 0 WHERE id = :id_document";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id_document' => $id_document]);

            $pdo->commit();
            $flash = 'Emprunt enregistré.';
        } catch (Exception $e) {
            $pdo->rollBack();
            $flash = 'Erreur lors de l\'emprunt : ' . $e->getMessage();
        }

        $docsDispo = $pdo->query("SELECT id, titre FROM document WHERE disponible = 1 ORDER BY titre")->fetchAll();
    } else {
        $flash = 'Tous les champs sont obligatoires.';
    }
}

// Emprunts en cours
$sql = "SELECT e.id, a.nom, a.prenom, d.titre, e.date_emprunt, e.date_retour_prevue,
               (e.date_retour_prevue < CURDATE()) AS en_retard
        FROM emprunt e
        JOIN adherent a ON e.id_adherent = a.id
        JOIN document d ON e.id_document = d.id
        WHERE e.statut = 'en_cours'
        ORDER BY e.date_emprunt DESC";
$emprunts = $pdo->query($sql)->fetchAll();

// Historique récent
$sql = "SELECT e.id, a.nom, a.prenom, d.titre, e.date_emprunt, e.date_retour_effective, e.statut
        FROM emprunt e
        JOIN adherent a ON e.id_adherent = a.id
        JOIN document d ON e.id_document = d.id
        WHERE e.statut <> 'en_cours'
        ORDER BY e.date_emprunt DESC
        LIMIT 10";
$historique = $pdo->query($sql)->fetchAll();

include 'header.php';
?>
<h2>Gestion des emprunts</h2>

<?php if ($flash): ?>
    <div class="flash"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<div style="display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;">

    <!-- Formulaire nouvel emprunt -->
    <div style="flex:1.2; min-width:260px;">
        <div style="background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Nouvel emprunt</h3>
            <form method="post">
                <p>
                    <label>Adhérent</label><br>
                    <select name="id_adherent" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($adhs as $a): ?>
                            <option value="<?= $a['id'] ?>">
                                <?= htmlspecialchars($a['nom'] . ' ' . $a['prenom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <p>
                    <label>Document</label><br>
                    <select name="id_document" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($docsDispo as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['titre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </p>
                <p>
                    <label>Date de retour prévue</label><br>
                    <input type="date" name="date_retour_prevue" required>
                </p>
                <p>
                    <input type="submit" value="Enregistrer l'emprunt" style="width:100%;">
                </p>
            </form>
        </div>
    </div>

    <!-- Emprunts en cours + historique -->
    <div style="flex:2; min-width:320px; display:flex; flex-direction:column; gap:20px;">

        <div style="background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Emprunts en cours</h3>
            <?php if (!$emprunts): ?>
                <p style="font-size:0.9rem; color:#7a5b65;">Aucun emprunt en cours.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Adhérent</th>
                        <th>Document</th>
                        <th>Date d'emprunt</th>
                        <th>Retour prévu</th>
                        <th>Action</th>
                    </tr>
                    <?php foreach ($emprunts as $e): ?>
                        <tr>
                            <td><?= $e['id'] ?></td>
                            <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>
                            <td><?= htmlspecialchars($e['titre']) ?></td>
                            <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
                            <td style="<?= $e['en_retard'] ? 'color:#c62828; font-weight:bold;' : '' ?>">
                                <?= htmlspecialchars($e['date_retour_prevue']) ?>
                                <?php if ($e['en_retard']): ?>
                                    <span style="font-size:0.8rem;">(retard)</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="emprunts.php?retour=<?= $e['id'] ?>"
                                   onclick="return confirm('Confirmer le retour de ce document ?');">
                                    Retourner
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

        <div style="background:#fef6f8; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Historique récent</h3>
            <?php if (!$historique): ?>
                <p style="font-size:0.9rem; color:#7a5b65;">Aucun historique d'emprunt pour le moment.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Adhérent</th>
                        <th>Document</th>
                        <th>Emprunt</th>
                        <th>Retour</th>
                        <th>Statut</th>
                    </tr>
                    <?php foreach ($historique as $h): ?>
                        <tr>
                            <td><?= htmlspecialchars($h['nom'] . ' ' . $h['prenom']) ?></td>
                            <td><?= htmlspecialchars($h['titre']) ?></td>
                            <td><?= htmlspecialchars($h['date_emprunt']) ?></td>
                            <td><?= htmlspecialchars($h['date_retour_effective']) ?></td>
                            <td><?= htmlspecialchars($h['statut']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
