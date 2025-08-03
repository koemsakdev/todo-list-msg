<?php
function dbConnect()
{
    $db = new PDO('mysql:host=localhost;dbname=todo_list;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}

function createNewUser($db, $first_name, $last_name, $email, $password)
{
    $verified = "Y";

    // Check if email already exists
    $stmt = $db->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    if ($stmt->rowCount() > 0) {
        return [
            'success' => false,
            'message' => 'Email already exists'
        ];
    }

    // Check if the email is valid
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Invalid email'
        ];
    }

    // Generate token and expiration date
    $token = bin2hex(random_bytes(32)); // 64-character token
    $token_expired_at = date('Y-m-d H:i:s', strtotime('+1 month'));

    // Set timestamps
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;

    // Insert user
    $stmt = $db->prepare('
        INSERT INTO users (first_name, last_name, email, password, verified, token, token_expired_at, created_at, updated_at)
        VALUES (:first_name, :last_name, :email, :password, :verified, :token, :token_expired_at, :created_at, :updated_at)
    ');
    $stmt->execute([
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'verified' => $verified,
        'token' => $token,
        'token_expired_at' => $token_expired_at,
        'created_at' => $created_at,
        'updated_at' => $updated_at
    ]);

    return [
        'success' => true,
        'message' => 'User created successfully',
        'data' => $db->lastInsertId()
    ];
}


function loginUser($db, $email, $password) {
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Invalid email format'
        ];
    }

    // Check if user exists
    $stmt = $db->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return [
            'success' => false,
            'message' => 'User not found. Please try again with the valid credentials'
        ];
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        return [
            'success' => false,
            'message' => 'Invalid password. Please try again with the valid credentials'
        ];
    }

    // Optional: Check if token expired
    if (!empty($user['token_expired_at']) && strtotime($user['token_expired_at']) < time()) {
        return [
            'success' => false,
            'message' => 'Session token expired, please login again'
        ];
    }

    // Optional: Generate a new token and update `token_expired_at`
    $newToken = bin2hex(random_bytes(32));
    $newTokenExpired = date('Y-m-d H:i:s', strtotime('+1 month'));

    $update = $db->prepare("UPDATE users SET token = :token, token_expired_at = :expired, updated_at = :updated_at WHERE user_id = :id");
    $update->execute([
        'token' => $newToken,
        'expired' => $newTokenExpired,
        'updated_at' => date('Y-m-d H:i:s'),
        'id' => $user['user_id']
    ]);

    // Remove password from result
    unset($user['password']);

    // Return success
    return [
        'success' => true,
        'message' => 'Login successful',
        'user' => $user,
        'token' => $newToken
    ];
}


function logoutUser($db, $user_id) {
    $update = $db->prepare("UPDATE users SET token = NULL, token_expired_at = NULL, updated_at = :updated_at WHERE user_id = :id");
    $update->execute([
        'updated_at' => date('Y-m-d H:i:s'),
        'id' => $user_id
    ]);

    // Remove token cookie if used
    if (isset($_COOKIE['auth_token'])) {
        setcookie('auth_token', '', time() - 3600, '/');
    }

    return [
        'success' => true,
        'message' => 'Logout successful'
    ];
}