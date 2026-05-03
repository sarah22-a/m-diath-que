<?php
$pageTitle = 'Tableau de bord';
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['user']['role'] ?? '';

// Stats générales
$nbDocs = $pdo->query("SELECT COUNT(*) AS c FROM document")->fetch()['c'] ?? 0;
$nbAdh  = $pdo->query("SELECT COUNT(*) AS c FROM adherent")->fetch()['c'] ?? 0;
$nbEmp  = $pdo->query("SELECT COUNT(*) AS c FROM emprunt WHERE statut = 'en_cours'")->fetch()['c'] ?? 0;

// Derniers emprunts (5 derniers)
$sql = "SELECT e.date_emprunt, d.titre, a.nom, a.prenom
        FROM emprunt e
        JOIN document d ON e.id_document = d.id
        JOIN adherent a ON e.id_adherent = a.id
        ORDER BY e.date_emprunt DESC
        LIMIT 5";
$derniersEmprunts = $pdo->query($sql)->fetchAll();

include 'header.php';
?>
<h2>Tableau de bord</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;">

    <!-- Colonne gauche : info utilisateur + stats -->
    <div style="flex:2; min-width:250px;">
        <div style="background:#fef6f8; border-radius:12px; padding:15px; margin-bottom:20px; box-shadow:0 2px 6px rgba(0,0,0,0.05);">
            <p style="margin:0 0 5px 0; font-size:0.9rem; color:#7a5b65;">Connecté en tant que</p>
            <p style="margin:0; font-size:1.2rem;">
                <strong><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong>
                <span style="font-size:0.9rem; color:#7a5b65;">
                    (<?= htmlspecialchars($role) ?>)
                </span>
            </p>
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:15px;">
            <div style="flex:1; min-width:160px; background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06); border-top:4px solid #f7cfdc;">
                <h3 style="margin:0 0 5px 0; font-size:1rem;">Documents</h3>
                <p style="font-size:2rem; margin:5px 0;"><?= (int)$nbDocs ?></p>
                <p style="margin:0; font-size:0.9rem; color:#7a5b65;">Éléments au catalogue.</p>
            </div>

            <div style="flex:1; min-width:160px; background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06); border-top:4px solid #f7cfdc;">
                <h3 style="margin:0 0 5px 0; font-size:1rem;">Adhérents</h3>
                <p style="font-size:2rem; margin:5px 0;"><?= (int)$nbAdh ?></p>
                <p style="margin:0; font-size:0.9rem; color:#7a5b65;">Personnes inscrites.</p>
            </div>

            <div style="flex:1; min-width:160px; background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06); border-top:4px solid #f7cfdc;">
                <h3 style="margin:0 0 5px 0; font-size:1rem;">Emprunts en cours</h3>
                <p style="font-size:2rem; margin:5px 0;"><?= (int)$nbEmp ?></p>
                <p style="margin:0; font-size:0.9rem; color:#7a5b65;">Documents actuellement sortis.</p>
            </div>
        </div>

        <?php if (in_array($role, ['admin','bibliothecaire'], true)): ?>
            <div style="margin-top:25px; background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                <h3 style="margin-top:0;">Actions rapides</h3>
                <ul style="margin:0; padding-left:18px;">
                    <li><a href="documents.php">Ajouter / gérer les documents</a></li>
                    <li><a href="adherents.php">Gérer les adhérents</a></li>
                    <li><a href="emprunts.php">Créer ou clôturer un emprunt</a></li>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <!-- Colonne droite : derniers emprunts -->
    <div style="flex:1.5; min-width:260px;">
        <div style="background:#ffffff; border-radius:12px; padding:15px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
            <h3 style="margin-top:0;">Derniers emprunts</h3>
            <?php if (!$derniersEmprunts): ?>
                <p style="font-size:0.9rem; color:#7a5b65;">Aucun emprunt enregistré pour le moment.</p>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Date</th>
                        <th>Document</th>
                        <th>Adhérent</th>
                    </tr>
                    <?php foreach ($derniersEmprunts as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
                            <td><?= htmlspecialchars($e['titre']) ?></td>
                            <td><?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>
