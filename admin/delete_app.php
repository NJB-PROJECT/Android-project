<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

requireAdmin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Delete App (Cascade will handle screenshots and reviews if foreign keys are set up correctly, but let's be safe)
    try {
        // Screenshots should cascade delete based on DB schema but let's just delete the app
        $stmt = $pdo->prepare("DELETE FROM apps WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: dashboard.php?msg=deleted");
    } catch (PDOException $e) {
        die("Error deleting app: " . $e->getMessage());
    }
} else {
    header("Location: dashboard.php");
}
?>
