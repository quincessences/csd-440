<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Palindromes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        h1 {
            color: #333;
        }
        .result {
            margin-bottom: 30px;
            padding: 10px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

<h1>Palindrome Checker</h1>

<?php
/**
 * function - isPalindrome
 */
function isPalindrome($input) {
    // normalized
    $normalized = strtolower(str_replace(' ', '', $input));

    // reversed
    $reversed = strrev($normalized);

    // compared
    return $normalized === $reversed;
}

/**
 * function -  displayResult
 */
function displayResult($text) {
    $normalized = strtolower(str_replace(' ', '', $text));
    $reversed = strrev($normalized);

    echo "<div class='result'>";
    echo "<strong>Original:</strong> $text <br>";
    echo "<strong>Forwards:</strong> $normalized <br>";
    echo "<strong>Backwards:</strong> $reversed <br>";

    if (isPalindrome($text)) {
        echo "<strong>Result:</strong> Yes, a palindrome.";
    } else {
        echo "<strong>Result:</strong> No, not a palindrome.";
    }

    echo "</div>";
}

// test cases
displayResult("civic");
displayResult("deed");
displayResult("kayak");
displayResult("hobbit");
displayResult("twenty");
displayResult("program");

?>

</body>
</html>