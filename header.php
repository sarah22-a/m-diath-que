<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Médiathèque';
}

$currentPage = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['user']['role'] ?? null;

// Classe CSS pour la couleur du rôle
$roleClass = '';
if ($role === 'admin') {
    
} elseif ($role === 'bibliothecaire') {
    $roleClass = 'role-biblio';
} elseif ($role === 'adherent') {
    $roleClass = 'role-adherent';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        :root {
            --rose-poudre-fond: #fdecef;
            --rose-poudre: #f7cfdc;
            --rose-poudre-fonce: #e6a6bd;
            --texte-principal: #3b2b30;
            --blanc: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--rose-poudre-fond);
            color: var(--texte-principal);
        }
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(90deg, rgba(247, 207, 220, 0.96), rgba(230, 166, 189, 0.96));
            backdrop-filter: blur(6px);
            color: var(--blanc);
            padding: 10px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e58daf;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .brand-text {
            display: flex;
            flex-direction: column;
        }
        .brand-title {
            margin: 0;
            font-size: 1.3rem;
            letter-spacing: 0.03em;
        }
        .brand-sub {
            margin: 0;
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .nav-link {
            color: var(--blanc);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            border: 1px solid transparent;
            transition: background 0.2s, border-color 0.2s, transform 0.1s;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-1px);
        }
        .nav-link--active {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.6);
        }

        .nav-search {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
        }
        .nav-search input[type="text"] {
            padding: 5px 8px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.7);
            background: rgba(255,255,255,0.2);
            color: #fff;
            font-size: 0.85rem;
            min-width: 130px;
        }
        .nav-search input::placeholder {
            color: rgba(255,255,255,0.8);
        }
        .nav-search button {
            background: rgba(255,255,255,0.9);
            color: #e58daf;
            border: none;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.8rem;
            cursor: pointer;
            font-weight: bold;
        }
        .nav-search button:hover {
            background: #ffffff;
        }

        .user-chip {
            margin-left: 8px;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.14);
            white-space: nowrap;
        }
        .user-chip.role-admin {
            border-color: #ffe082;
            background: rgba(255, 244, 179, 0.3);
        }
        .user-chip.role-biblio {
            border-color: #b3e5fc;
            background: rgba(179, 229, 252, 0.3);
        }
        .user-chip.role-adherent {
            border-color: #c8e6c9;
            background: rgba(200, 230, 201, 0.3);
        }

        .container {
            max-width: 1100px;
            margin: 20px auto;
            background: var(--blanc);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        h2 {
            border-bottom: 2px solid var(--rose-poudre);
            padding-bottom: 5px;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #f0d5dd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background: var(--rose-poudre);
        }
        input[type="text"], input[type="email"], input[type="password"],
        input[type="number"], input[type="date"], select, textarea {
            width: 100%;
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #e2b5c4;
            font-family: inherit;
            font-size: 0.95rem;
        }
        button, input[type="submit"] {
            background: var(--rose-poudre-fonce);
            color: var(--blanc);
            border: none;
            padding: 8px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover, input[type="submit"]:hover {
            background: #d58daa;
        }
        .flash {
            padding: 10px 12px;
            border-radius: 8px;
            background: #fbe3e8;
            border: 1px solid #f1c3d1;
            margin-bottom: 10px;
        }
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }
            .nav {
                width: 100%;
                justify-content: space-between;
                gap: 6px;
            }
            .nav-search {
                flex: 1;
                justify-content: flex-end;
            }
            .nav-search input[type="text"] {
                width: 100%;
            }
        }
    </style>
</head>
<body class="role-<?= htmlspecialchars($role ?? 'guest') ?>">
<header>
    <div class="brand">
        <div class="brand-logo">M</div>
        <div class="brand-text">
            <h1 class="brand-title">Médiathèque</h1>
            <p class="brand-sub">Catalogue, adhérents & emprunts</p>
        </div>
    </div>

    <div class="nav">
        <div class="nav-links">
            <?php if (isset($_SESSION['user'])): ?>
                <a class="nav-link <?= $currentPage === 'index.php' ? 'nav-link--active' : '' ?>" href="index.php">
                    Accueil
                </a>

                <?php if (in_array($role, ['admin', 'bibliothecaire'], true)): ?>
                    <a class="nav-link <?= $currentPage === 'documents.php' ? 'nav-link--active' : '' ?>" href="documents.php">
                        Documents
                    </a>
                    <a class="nav-link <?= $currentPage === 'adherents.php' ? 'nav-link--active' : '' ?>" href="adherents.php">
                        Adhérents
                    </a>
                    <a class="nav-link <?= $currentPage === 'emprunts.php' ? 'nav-link--active' : '' ?>" href="emprunts.php">
                        Emprunts
                    </a>
                <?php endif; ?>

                <?php if ($role === 'adherent'): ?>
                    <a class="nav-link <?= $currentPage === 'mes_emprunts.php' ? 'nav-link--active' : '' ?>" href="mes_emprunts.php">
                        Mes emprunts
                    </a>
                <?php endif; ?>

                <a class="nav-link" href="logout.php">Déconnexion</a>

                <div class="user-chip <?= $roleClass ?>">
                    <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?>
                    (<?= htmlspecialchars($role ?? '') ?>)
                </div>
            <?php else: ?>
                <a class="nav-link <?= $currentPage === 'login.php' ? 'nav-link--active' : '' ?>" href="login.php">
                    Connexion
                </a>
                <a class="nav-link <?= $currentPage === 'inscription.php' ? 'nav-link--active' : '' ?>" href="inscription.php">
                    Inscription
                </a>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['user']) && in_array($role, ['admin', 'bibliothecaire'], true)): ?>
            <form class="nav-search" method="get" action="documents.php">
                <input type="text" name="search" placeholder="Rechercher un document...">
                <button type="submit">OK</button>
            </form>
        <?php endif; ?>
    </div>
</header>
<div class="container">