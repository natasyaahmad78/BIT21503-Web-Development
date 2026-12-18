
<?php
require 'db.php';

$matric = $_GET['matric'] ?? '';

$stmt = $conn->prepare("DELETE FROM students WHERE matric = ?");
$stmt->bind_param('s', $matric);

if ($stmt->execute()) {
    echo "Student deleted successfully!";
} else {
    echo "Error deleting student.";
}
?>

<br>
<a href="index.php">Back to Student List</a>
