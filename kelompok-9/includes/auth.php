<?php
session_start();

// Check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Redirect if not logged in
function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Get current user data
function getCurrentUser()
{
    if (!isLoggedIn()) {
        return null;
    }

    global $conn;

    $user_id = $_SESSION['user_id'];
    $query = "SELECT u.*, g.nama as guru_nama, g.mapel, s.nama as siswa_nama, s.kelas 
              FROM users u 
              LEFT JOIN guru g ON u.id = g.user_id 
              LEFT JOIN siswa s ON u.id = s.user_id 
              WHERE u.id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}
