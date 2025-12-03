<?php
include 'db.php';

$result = $conn->query("SELECT * FROM students ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Submitted Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Submitted Students</h2>
        <table border="1" width="100%" cellpadding="10">
            <tr>
                <th>Name</th>
                <th>Institution</th>
                <th>Course</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Company</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['institution']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['company']) ?></td>
                    <td><?= $row['submitted_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>