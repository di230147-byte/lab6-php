<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 Q1</title>
    <style>
        table { border-collapse: collapse; width: 50%; }
        td, th { border: 1px solid black; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<?php
$name = "Nurezzati Arissya binti Sharil";
$matric = "DI230147";
$course = "Bachelor in Information Technology with Honours";
$year = "Year 3";
$address = "No 8, Jalan Manis 15, Taman Manis 2, 86400 Parit Raja, Batu Pahat, Johor";
?>

<h2>Student Details</h2>
<table>
    <tr><th>Field</th><th>Value</th></tr>
    <tr><td>Name</td><td><?php echo $name; ?></td></tr>
    <tr><td>Matric Number</td><td><?php echo $matric; ?></td></tr>
    <tr><td>Course</td><td><?php echo $course; ?></td></tr>
    <tr><td>Year</td><td><?php echo $year; ?></td></tr>
    <tr><td>Address</td><td><?php echo $address; ?></td></tr>
</table>

</body>
</html>
