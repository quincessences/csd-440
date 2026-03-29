<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Number Randomizer Table</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
        }
        td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            width: 50px;
            height: 50px;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>PHP Number Randomizer Table</h2>

<table>
<?php
/*
    File Name: MariaTable2.php
    Author: Maria Michaels
    Date: 03/29/2026
    Description: Assignment 2 - Nested Loops
*/

// rows and columns
$rows = 5;
$cols = 5;

// loop 1
for ($i = 0; $i < $rows; $i++) {
?>
    <tr>
    <?php
    // loop 2
    for ($j = 0; $j < $cols; $j++) {
        // generate random numbers
        $randomNumber = rand(1, 100);
    ?>
        <td><?php echo $randomNumber; ?></td>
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