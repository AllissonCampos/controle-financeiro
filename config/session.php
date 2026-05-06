<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['usuario_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function getLoggedUserId(): int
{
    return (int) $_SESSION['usuario_id'];
}

function getLoggedUserName(): string
{
    return $_SESSION['usuario_nome'] ?? '';
}
