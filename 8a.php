<?php
// File to store visitor count
$file = "count.txt";

// If file does not exist, create it with 0
if (!file_exists($file)) {
    file_put_contents($file, 0);
}
// Read count
$count = file_get_contents($file);
// Increment count
$count++;

// Save updated count
file_put_contents($file, $count);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visitor Counter</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
        }
        h1 {
            color: blue;
        }
        h2 {
            color: green;
        }
    </style>
</head>
<body>
<h1>Welcome to My Website</h1>
<h2>Total Visitors: <?php echo $count; ?></h2>
</body>
</html>
