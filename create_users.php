<?php
// create_users.php - Script pour créer les comptes admin et bibliothécaire
// IMPORTANT : Supprime ce fichier après utilisation pour des raisons de sécurité !

require_once 'db.php';

$messages = [];

// Comptes à créer
$users = [
    [
        'nom' => 'Admin',
        'prenom' => 'Administrateur',
        'email' => 'admin@mediatheque.local',
        'motdepasse' => 'admin123',
        'role' => 'admin'
    ],
    [
        'nom' => 'Dupont',
        'prenom' => 'Marie',
        'email' => 'bibliothecaire@mediatheque.local',
        'motdepasse' => 'biblio123',
        'role' => 'bibliothecaire'
    ]
];

foreach ($users as $userData) {
    $email = $userData['email'];
    
    // Vérifier si l'utilisateur existe déjà
    $sql = "SELECT id FROM utilisateur WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    
    if ($stmt->fetch()) {
        $messages[] = "⚠️ L'utilisateur <strong>$email</strong> existe déjà. Ignoré.";
    } else {
        // Créer le compte
        $hash = password_hash($userData['motdepasse'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
                VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom' => $userData['nom'],
            'prenom' => $userData['prenom'],
            'email' => $email,
            'mot_de_passe' => $hash,
            'role' => $userData['role']
        ]);
        
        $messages[] = "✅ Compte créé : <strong>$email</strong> (rôle: {$userData['role']}, mot de passe: {$userData['motdepasse']})";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Création des comptes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fdecef;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h1 {
            color: #e6a6bd;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            background: #fef6f8;
            border-left: 4px solid #e6a6bd;
        }
        .warning {
            background: #fff3cd;
            border-left-color: #ffc107;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Création des comptes utilisateurs</h1>
        
        <?php foreach ($messages as $msg): ?>
            <div class="message"><?= $msg ?></div>
        <?php endforeach; ?>
        
        <div class="warning">
            <strong>⚠️ IMPORTANT :</strong><br>
            Supprime ce fichier (<code>create_users.php</code>) après utilisation pour des raisons de sécurité !
        </div>
        
        <p style="margin-top: 20px;">
            <a href="login.php">Aller à la page de connexion</a>
        </p>
    </div>
</body>
</html>