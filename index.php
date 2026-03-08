<?php
include 'db.php';
$result = $conn->query("SELECT * FROM emp_full_view");
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        th { background-color: #4CAF50; color: white; text-align: left; }
    </style>
</head>
<body>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Job Title</th>
        <th>Dates</th>
        <th>Manager</th>
        <th>Department</th>
        <th>Location</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['Employee ID']; ?></td>
        <td><?php echo $row['Full_name']; ?></td>
        <td><?php echo $row['Job Title']; ?></td>
        <td><?php echo $row['Employee Date']; ?></td>
        <td><?php echo $row['Manager Name']; ?></td>
        <td><?php echo $row['Department Name']; ?></td>
        <td><?php echo $row['Location']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>