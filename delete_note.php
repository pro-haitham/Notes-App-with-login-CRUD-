<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    redirect('login.php');
}

// Get logged-in user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// Get note ID from URL
if (!isset($_GET['id'])) {
    redirect('dashboard.php');
}

$note_id = (int)$_GET['id'];

// Delete note only if it belongs to the logged-in user
$stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $note_id, $user_id);

if ($stmt->execute()) {
    $stmt->close();
    redirect('dashboard.php'); // Go back to dashboard
} else {
    $message = "Error deleting note: " . $conn->error;
    echo "<p style='color:red;'>$message</p>";
}
?>
