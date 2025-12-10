<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 6 Q3</title>
</head>
<body>

<?php
// Function to calculate area of a rectangle
function calculateArea($width, $height) {
    return $width * $height;  // return area value
}

// Call the function with any values (example: 4 and 2)
$w = 4;
$h = 2;
$area = calculateArea($w, $h);
?>

<p>The area of a rectangle with a width of <?php echo $w; ?> and <?php echo $h; ?> is <?php echo $area; ?></p>

</body>
</html>
