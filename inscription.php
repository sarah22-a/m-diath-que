<?php
$pageTitle = 'Inscription';
require_once 'db.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motdepasse = $_POST['motdepasse'] ?? '';
    $motdepasse_confirm = $_POST['motdepasse_confirm'] ?? '';

    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($motdepasse)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Email invalide.';
    } elseif (strlen($motdepasse) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($motdepasse !== $motdepasse_confirm) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        // Vérifier si l'email existe déjà
        $sql = "SELECT id FROM utilisateur WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        
        if ($stmt->fetch()) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            // Créer le compte
            $hash = password_hash($motdepasse, PASSWORD_DEFAULT);
            $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
                    VALUES (:nom, :prenom, :email, :mot_de_passe, 'adherent')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'mot_de_passe' => $hash
            ]);
            
            $succes = 'Inscription réussie ! Vous allez être redirigé vers la page de connexion.';
            header('Refresh: 2; url=login.php');
        }
    }
}

include 'header.php';
?>
<div class="form-container">
    <div class="form-box">
        <h2>Inscription</h2>
        <p class="form-subtitle">Créez votre compte adhérent pour emprunter des documents</p>

        <?php if ($erreur): ?>
            <div class="flash flash-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="flash flash-success">
                <?= htmlspecialchars($succes) ?><br>
                <small>Redirection vers la page de connexion...</small>
            </div>
        <?php endif; ?>

        <?php if (!$succes): ?>
        <form method="post">
            <p>
                <label>Nom</label>
                <input type="text" name="nom" required 
                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </p>
            <p>
                <label>Prénom</label>
                <input type="text" name="prenom" required
                       value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </p>
            <p>
                <label>Email</label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </p>
            <p>
                <label>Mot de passe (minimum 6 caractères)</label>
                <input type="password" name="motdepasse" required minlength="6">
            </p>
            <p>
                <label>Confirmer le mot de passe</label>
                <input type="password" name="motdepasse_confirm" required minlength="6">
            </p>
            <p style="margin-top: 16px;">
                <input type="submit" value="S'inscrire" style="width: 100%;">
            </p>
            <p class="text-center" style="margin-top: 12px; font-size: 0.9rem;">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </p>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>
