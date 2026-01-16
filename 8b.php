<!DOCTYPE html>
<html>
<head>
    <title>Sort Students</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>
</head>

<body>

<?php
// DB Connection
$con = mysqli_connect("localhost", "root", "", "195StudentDB");

// Fetch records
$q = mysqli_query($con, "SELECT * FROM tblstudent");
$students = mysqli_fetch_all($q, MYSQLI_ASSOC);

// Function to display table
function showTable($students) {
    echo "<table>
            <tr>
                <th>ID</th><th>USN</th><th>Name</th><th>Department</th>
            </tr>";
    foreach ($students as $i => $s) {
        echo "<tr>
                <td>".($i+1)."</td>
                <td>{$s['USN']}</td>
                <td>{$s['Name']}</td>
                <td>{$s['Dept']}</td>
              </tr>";
    }
    echo "</table>";
}
?>

<h2>Before Sorting</h2>
<?php showTable($students); ?>

<?php
// Selection Sort by USN
$n = count($students);
for ($i = 0; $i < $n-1; $i++) {
    $min = $i;
    for ($j = $i+1; $j < $n; $j++) {
        if ($students[$j]['USN'] < $students[$min]['USN']) {
            $min = $j;
        }
    }
    $temp = $students[$i];
    $students[$i] = $students[$min];
    $students[$min] = $temp;
}
?>

<h2>After Sorting</h2>
<?php showTable($students); ?>

</body>
</html>
<?php