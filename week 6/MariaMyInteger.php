<!DOCTYPE html>
<html>
<head>
    <title>MariaMyInteger</title>
</head>
<body>

<?php
/*
    File Name: MariaMyInteger.php
    Author: Maria Michaels
    Date: 04/26/2026
    Description: Integer Class definition
*/
class MariaMyInteger {
    private $value;
    /*
     * constructor
     */
    public function __construct($num) {
        $this->value = $num;
    }
    /*
     * setter
     */
    public function setValue($num) {
        $this->value = $num;
    }
    /*
     * getter method
     */
    public function getValue() {
        return $this->value;
    }
    /**
     * check if number is even
     */
    public function isEven($num) {
        return ($num % 2 == 0);
    }
    /**
     * check if number is odd
     */
    public function isOdd($num) {
        return ($num % 2 != 0);
    }
    /*
     * check if prime
     */
    public function isPrime() {
        if ($this->value <= 1) return false;

        for ($i = 2; $i <= sqrt($this->value); $i++) {
            if ($this->value % $i == 0) {
                return false;
            }
        }
        return true;
    }
}

/* --------------------------
   TESTING THE CLASS
-------------------------- */

$obj1 = new MariaMyInteger(7);
$obj2 = new MariaMyInteger(20);

// Display results
echo "<h1>New Class - MariaMyInteger</h1>";

// Object 1
echo "<h3>1st Object Value: " . $obj1->getValue() . "</h3>";
echo "Is even? " . ($obj1->isEven($obj1->getValue()) ? "Yes" : "No") . "<br>";
echo "Is odd? " . ($obj1->isOdd($obj1->getValue()) ? "Yes" : "No") . "<br>";
echo "Is prime? " . ($obj1->isPrime() ? "Yes" : "No") . "<br><br>";

// Object 2
echo "<h3>2nd Object Value: " . $obj2->getValue() . "</h3>";
echo "Is even? " . ($obj2->isEven($obj2->getValue()) ? "Yes" : "No") . "<br>";
echo "Is odd? " . ($obj2->isOdd($obj2->getValue()) ? "Yes" : "No") . "<br>";
echo "Is prime? " . ($obj2->isPrime() ? "Yes" : "No") . "<br><br>";

// Test setter
$obj2->setValue(13);
echo "<h3>2nd Object New Value: " . $obj2->getValue() . "</h3>";
echo "Is prime? " . ($obj2->isPrime() ? "Yes" : "No") . "<br>";

?>

</body>
</html>