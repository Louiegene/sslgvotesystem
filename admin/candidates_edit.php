<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'includes/session.php';

// Check if database connection exists
if (!isset($conn) || !$conn) {
    die('Database connection failed');
}

// Set charset for proper handling of Unicode characters (like Filipino letters and emojis)
mysqli_set_charset($conn, "utf8mb4");

if (isset($_POST['edit'])) {
    // Validate and sanitize input
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $position = filter_var($_POST['position'], FILTER_VALIDATE_INT);
    $platform = trim($_POST['platform']);

    // Unicode sanitation: remove invisible directional and non-breaking characters
    $platform = preg_replace('/[\x{200E}\x{200F}\x{202A}-\x{202E}\x{2066}-\x{2069}\x{00A0}\x{2011}]/u', '', $platform);

    // Ensure string is valid UTF-8 (in case of copy-paste from Word/PDF)
    $platform = mb_convert_encoding($platform, 'UTF-8', 'UTF-8');

    // Validate required fields
    if (!$id || empty($firstname) || empty($lastname) || !$position || empty($platform)) {
        $_SESSION['error'] = 'All fields are required and must be valid';
        header('location: candidates.php');
        exit();
    }

    // Enforce character length limits
    if (strlen($firstname) > 50 || strlen($lastname) > 50) {
        $_SESSION['error'] = 'Name fields must be 50 characters or less';
        header('location: candidates.php');
        exit();
    }

    // Prevent potential overflow in platform field
    if (strlen($platform) > 4294967295) {
        $_SESSION['error'] = 'Platform content is too long';
        header('location: candidates.php');
        exit();
    }

    // Use prepared statements to prevent SQL injection
    $sql = "UPDATE candidates SET firstname = ?, lastname = ?, position_id = ?, platform = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssiss", $firstname, $lastname, $position, $platform, $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $_SESSION['success'] = 'Candidate updated successfully';
            } else {
                $_SESSION['error'] = 'No candidate found with that ID or no changes made';
            }
        } else {
            $_SESSION['error'] = 'Database error: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = 'Database prepare error: ' . $conn->error;
    }
} else {
    $_SESSION['error'] = 'Invalid request method';
}

header('location: candidates.php');
exit();
?>
