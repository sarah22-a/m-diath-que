<?php
$pageTitle = 'Adhérents';
require_once 'db.php';
require_once 'auth.php';

requireRole(['admin', 'bibliothecaire']);

$flash = '';

// Suppression
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];

    $sql = "SELECT COUNT(*) AS c FROM emprunt WHERE id_adherent = :id AND statut = 'en_cours'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $count = $stmt->fetch()['c'] ?? 0;

    if ($count > 0) {
        $flash = "Impossible de supprimer : adhérent avec des emprunts en cours.";
    } else {
        $sql = "DELETE FROM adherent WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $flash = "Adhérent supprimé.";
    }
}

// Ajout / modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_edit = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '' || $prenom === '') {
        $flash = 'Nom et prénom sont obligatoires.';
    } else {
        if ($id_edit > 0) {
            $sql = "UPDATE adherent
                    SET nom = :nom,
                        prenom = :prenom,
                        adresse = :adresse,
                        telephone = :telephone,
                        email = :email
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'adresse' => $adresse,
                'telephone' => $telephone,
                'email' => $email ?: null,
                'id' => $id_edit
            ]);
            $flash = "Adhérent modifié.";
        } else {
            $sql = "INSERT INTO adherent (nom, prenom, adresse, telephone, email)
                    VALUES (:nom, :prenom, :adresse, :telephone, :email)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'adresse' => $adresse,
                'telephone' => $telephone,
                'email' => $email ?: null
            ]);
            $flash = 'Adhérent ajouté.';
        }
    }
}

// Adhérent à éditer
$adhEdit = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $sql = "SELECT * FROM adherent WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_edit]);
    $adhEdit = $stmt->fetch();
}

// Recherche
$search = trim($_GET['search'] ?? '');
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(nom LIKE :s OR prenom LIKE :s OR email LIKE :s)";
    $params['s'] = '%'.$search.'%';
}
$whereSql = $where ? 'WHERE '.implode(' AND ', $where) : '';

$sql = "SELECT * FROM adherent $whereSql ORDER BY nom, prenom";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$adhs = $stmt->fetchAll();

include 'header.php';
?>
<h2>Gestion des adhérents</h2>

<?php if ($flash): ?>
    <div class="flash"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<div style="display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;">

    <!-- Formulaire recherche + ajout / édition -->
    <div style="flex:1.2; min-width:260px;">
        <div style="background:#fef6f8; border-radius:12px; padding:15px; margin-bottom:18px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Recherche</h3>
            <form method="get">
                <p>
                    <label>Nom, prénom ou email</label><br>
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
                </p>
                <p style="display:flex; gap:8px;">
                    <button type="submit">Rechercher</button>
                    <a href="adherents.php">
                        <button type="button">Réinitialiser</button>
                    </a>
                </p>
            </form>
        </div>

        <div style="background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;"><?= $adhEdit ? 'Modifier un adhérent' : 'Ajouter un adhérent' ?></h3>
            <form method="post">
                <?php if ($adhEdit): ?>
                    <input type="hidden" name="id" value="<?= $adhEdit['id'] ?>">
                <?php endif; ?>
                <p>
                    <label>Nom</label><br>
                    <input type="text" name="nom" required
                           value="<?= htmlspecialchars($adhEdit['nom'] ?? '') ?>">
                </p>
                <p>
                    <label>Prénom</label><br>
                    <input type="text" name="prenom" required
                           value="<?= htmlspecialchars($adhEdit['prenom'] ?? '') ?>">
                </p>
                <p>
                    <label>Adresse</label><br>
                    <input type="text" name="adresse"
                           value="<?= htmlspecialchars($adhEdit['adresse'] ?? '') ?>">
                </p>
                <p>
                    <label>Téléphone</label><br>
                    <input type="text" name="telephone"
                           value="<?= htmlspecialchars($adhEdit['telephone'] ?? '') ?>">
                </p>
                <p>
                    <label>Email</label><br>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($adhEdit['email'] ?? '') ?>">
                </p>
                <p>
                    <input type="submit"
                           value="<?= $adhEdit ? 'Enregistrer les modifications' : 'Ajouter l\'adhérent' ?>"
                           style="width:100%;">
                </p>
            </form>
        </div>
    </div>

    <!-- Liste -->
    <div style="flex:2; min-width:300px;">
        <div style="background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Résultats (<?= count($adhs) ?>)</h3>
            <?php if (!$adhs): ?>
                <p style="font-size:0.9rem; color:#7a5b65;">Aucun adhérent trouvé.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($adhs as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['nom']) ?></td>
                            <td><?= htmlspecialchars($a['prenom']) ?></td>
                            <td><?= htmlspecialchars($a['email']) ?></td>
                            <td><?= htmlspecialchars($a['telephone']) ?></td>
                            <td>
                                <a href="adherents.php?edit=<?= $a['id'] ?>">Modifier</a> |
                                <a href="adherents.php?supprimer=<?= $a['id'] ?>"
                                   onclick="return confirm('Supprimer cet adhérent ?');">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
