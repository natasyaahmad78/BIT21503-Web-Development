


<?php
require 'db.php';

$result = $conn->query("SELECT * FROM students");
?>

<h2>Student List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Programme</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['matric']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['programme']; ?></td>
            <td>
                <a href="edit.php?matric=<?php echo urlencode($row['matric']); ?>">
                    Edit
                </a>

                |

                <a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>"
                   onclick="return confirm('Are you sure you want to delete this student?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

