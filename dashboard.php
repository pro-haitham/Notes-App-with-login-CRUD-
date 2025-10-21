<?php
session_start();
include 'includes/db.php';
include 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    redirect('login.php'); // use our helper function
}

// Get logged-in user ID
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$stmt->bind_result($user_id);
$stmt->fetch();
$stmt->close();

// Fetch notes for this user
$stmt = $conn->prepare("SELECT id, title, content, created_at, updated_at FROM notes WHERE user_id = ? ORDER BY updated_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Notes App</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <a href="add_note.php">Add New Note</a> | 
    <a href="logout.php">Logout</a>
    <hr>

    <h3>Your Notes:</h3>
    <?php if ($result->num_rows > 0): ?>
        <ul>
            <?php while ($note = $result->fetch_assoc()): ?>
                <li>
                    <strong><?php echo htmlspecialchars($note['title']); ?></strong> 
                    (Last updated: <?php echo $note['updated_at']; ?>)
                    <br>
                    <?php echo nl2br(htmlspecialchars($note['content'])); ?><br>
                    <a href="edit_note.php?id=<?php echo $note['id']; ?>">Edit</a> | 
                    <a href="delete_note.php?id=<?php echo $note['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </li>
                <hr>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>You have no notes yet. <a href="add_note.php">Add your first note</a>.</p>
    <?php endif; ?>

</body>
</html>
