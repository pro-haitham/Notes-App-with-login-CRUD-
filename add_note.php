<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

if (!isset($_SESSION['username'])) {
    redirect('login.php'); // user is not logged in
}


$message = "";

// Get logged-in user ID
// Get logged-in user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($user_id);
if (!$stmt->fetch()) {
    // If the username doesn't exist in DB
    $stmt->close();
    redirect('login.php');
}
$stmt->close();



// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $content);

        if ($stmt->execute()) {
            $message = "Note added successfully!";
            redirect('dashboard.php'); // redirect back to dashboard
        } else {
            $message = "Error: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "Please fill in both title and content.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Note - Notes App</title>
</head>
<body>
    <h2>Add a New Note</h2>
    <a href="dashboard.php">Back to Dashboard</a> | 
    <a href="logout.php">Logout</a>
    <hr>

    <?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>

    <form method="POST" action="">
        <label>Title:</label><br>
        <input type="text" name="title" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="6" cols="50" required></textarea><br><br>

        <button type="submit">Add Note</button>
    </form>
</body>
</html>