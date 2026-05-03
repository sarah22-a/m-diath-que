<?php
require_once 'db.php';

// à adapter si besoin
$email = 'admin@mediatheque.local';
$motdepasseClair = 'admin123';

// Génère le hash du mot de passe
$hash = password_hash($motdepasseClair, PASSWORD_DEFAULT);

// Met à jour l'utilisateur admin existant
$sql = "UPDATE utilisateur SET mot_de_passe = :hash WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'hash' => $hash,
    'email' => $email
]);

echo "Mot de passe admin mis à jour. Mot de passe = {$motdepasseClair}";
