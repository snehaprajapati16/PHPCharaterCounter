<!DOCTYPE html>
<html>
<head>
    <title>PHP Character Counter</title>
</head>
<body>

<h2>Character Counter</h2>

<form method="post">
    <label>Enter a string:</label><br><br>
    <input type="text" name="text" required>
    <br><br>
    <input type="submit" name="submit" value="Count">
</form>

<?php

function countUpper($str)
{
    $count = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        if (ctype_upper($str[$i])) {
            $count++;
        }
    }

    return $count;
}

function countLower($str)
{
    $count = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        if (ctype_lower($str[$i])) {
            $count++;
        }
    }

    return $count;
}

function countDigit($str)
{
    $count = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        if (ctype_digit($str[$i])) {
            $count++;
        }
    }

    return $count;
}

function countSpecial($str)
{
    $count = 0;

    for ($i = 0; $i < strlen($str); $i++) {
        if (!ctype_alnum($str[$i]) && $str[$i] != " ") {
            $count++;
        }
    }

    return $count;
}

if (isset($_POST['submit'])) {

    $text = $_POST['text'];

    echo "<h3>Result</h3>";
    echo "Original String: " . htmlspecialchars($text) . "<br>";
    echo "Uppercase Characters: " . countUpper($text) . "<br>";
    echo "Lowercase Characters: " . countLower($text) . "<br>";
    echo "Digits: " . countDigit($text) . "<br>";
    echo "Special Characters: " . countSpecial($text) . "<br>";
}

?>

</body>
</html>