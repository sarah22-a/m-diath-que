<?php
$pageTitle = 'Connexion';
require_once 'db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motdepasse = $_POST['motdepasse'] ?? '';

    if (empty($email) || empty($motdepasse)) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {
        $sql = "SELECT * FROM utilisateur WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($motdepasse, $user['mot_de_passe'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'role' => $user['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $erreur = 'Identifiants incorrects.';
        }
    }
}

include 'header.php';
?>
<div class="form-container">
    <div class="form-box">
        <h2>Connexion</h2>
        <p class="form-subtitle">Connectez-vous pour accéder à la médiathèque</p>

        <?php if ($erreur): ?>
            <div class="flash flash-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="post">
            <p>
                <label>Email</label>
                <input type="email" name="email" required placeholder="vous@example.com" 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </p>
            <p>
                <label>Mot de passe</label>
                <input type="password" name="motdepasse" required placeholder="Votre mot de passe">
            </p>
            <p style="margin-top: 16px;">
                <input type="submit" value="Se connecter" style="width: 100%;">
            </p>
            <p class="text-center" style="margin-top: 12px; font-size: 0.9rem;">
                Pas encore de compte ? <a href="inscription.php">Créer un compte adhérent</a>
            </p>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>