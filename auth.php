<?php
// auth.php - Fonctions d'authentification et vérification des rôles
require_once __DIR__ . '/config.php';

/**
 * Vérifie que l'utilisateur est connecté
 * Redirige vers login.php si non connecté
 */
function requireLogin(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Vérifie que l'utilisateur a l'un des rôles requis
 * @param array $roles Liste des rôles autorisés (ex: ['admin', 'bibliothecaire'])
 */
function requireRole(array $roles): void {
    requireLogin();
    $userRole = $_SESSION['user']['role'] ?? '';
    if (!in_array($userRole, $roles, true)) {
        http_response_code(403);
        die('Accès refusé. Rôle requis : ' . implode(', ', $roles));
    }
}

/**
 * Vérifie si l'utilisateur a un rôle spécifique
 * @param string $role Le rôle à vérifier
 * @return bool
 */
function hasRole(string $role): bool {
    return isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === $role;
}

/**
 * Vérifie si l'utilisateur a l'un des rôles spécifiés
 * @param array $roles Liste des rôles
 * @return bool
 */
function hasAnyRole(array $roles): bool {
    if (!isset($_SESSION['user'])) {
        return false;
    }
    $userRole = $_SESSION['user']['role'] ?? '';
    return in_array($userRole, $roles, true);
}
