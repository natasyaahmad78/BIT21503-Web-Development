
<?php
require 'db.php';

$matric = $_GET['matric'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare(
        "UPDATE students SET name = ?, programme = ? WHERE matric = ?"
    );

    $stmt->bind_param(
        'sss',
        $_POST['name'],
        $_POST['programme'],
        $matric
    );

    $stmt->execute();

    echo "Student updated successfully!";
}

$stmt = $conn->prepare("SELECT * FROM students WHERE matric = ?");
$stmt->bind_param('s', $matric);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<h2>Edit Student</h2>

<form method="post">
    Name:
    <input name="name"
           value="<?php echo htmlspecialchars($student['name']); ?>"
           required><br>

    Programme:
    <input name="programme"
           value="<?php echo htmlspecialchars($student['programme']); ?>"
           required><br>

    <button type="submit">Update Student</button>
</form>

