<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Sum Table</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
        }
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            width: 60px;
            height: 60px;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>PHP Random Sum Table</h2>

<?php
/*
    File Name: MariaTable3.php
    Author: Maria Michaels
    Date: 04/05/2026
    Description: Assignment 3 - generate a table where a cell displays sum
*/

// external file
include 'MariaExtFunction.php';

$rows = 5;
$cols = 5;
?>

<table>
<?php

for ($i = 0; $i < $rows; $i++) {
?>
    <tr>
    <?php
    for ($j = 0; $j < $cols; $j++) {
        // generate two numbers
        $num1 = rand(1, 50);
        $num2 = rand(1, 50);

        // get sum
        $sum = getSum($num1, $num2);
    ?>
        <td><?php echo $sum; ?></td>
    <?php
    }
    ?>
    </tr>
<?php
}
?>
</table>

</body>
</html>