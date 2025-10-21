<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    redirect('login.php');
}

$message = "";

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

// Fetch the note to edit
$stmt = $conn->prepare("SELECT title, content FROM notes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $note_id, $user_id);
$stmt->execute();
$stmt->bind_result($title, $content);
if (!$stmt->fetch()) {
    $stmt->close();
    redirect('dashboard.php'); // Note not found or not owned by this user
}
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_title = sanitize_input($_POST['title']);
    $new_content = sanitize_input($_POST['content']);

    if (!empty($new_title) && !empty($new_content)) {
        $stmt = $conn->prepare("UPDATE notes SET title = ?, content = ?, updated_at = NOW() WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssii", $new_title, $new_content, $note_id, $user_id);

        if ($stmt->execute()) {
            redirect('dashboard.php'); // Redirect after successful update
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
    <title>Edit Note - Notes App</title>
</head>
<body>
    <h2>Edit Note</h2>
    <a href="dashboard.php">Back to Dashboard</a> | 
    <a href="logout.php">Logout</a>
    <hr>

    <?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>

    <form method="POST" action="">
        <label>Title:</label><br>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required><br><br>

        <label>Content:</label><br>
        <textarea name="content" rows="6" cols="50" required><?php echo htmlspecialchars($content); ?></textarea><br><br>

        <button type="submit">Update Note</button>
    </form>
</body>
</html>