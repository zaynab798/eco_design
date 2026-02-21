<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'connexion.php'; 

function isLoggedIn() {
    return isset($_SESSION['user_id']); 
}

function login($email, $password) {
    global $connexion;
    $stmt = $connexion->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id']; 
        $_SESSION['user'] = $user; 
        return true;
    }
    return false;
}

function logout() {
    $_SESSION = array();
    session_destroy();
}
?>