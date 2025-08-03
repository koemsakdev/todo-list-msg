<?php
function getAuthenticatedUser($db)
{
    $token = $_COOKIE['auth_token'] ?? null;

    if (!$token)
        return null;

    $stmt = $db->prepare("SELECT * FROM users WHERE token = :token AND token_expired_at > NOW()");
    $stmt->execute(['token' => $token]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}