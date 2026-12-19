<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PHP String Operations</title>

<style>

body{
font-family:Arial;
background:#eef2f7;
}

.container{
width:420px;
margin:60px auto;
background:white;
padding:20px;
border-radius:6px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#003366;
}

input{
width:100%;
padding:8px;
margin:8px 0;
}

button{
width:100%;
padding:8px;
background:#003366;
color:white;
border:none;
}

.result{
margin-top:15px;
background:#f4f6f9;
padding:10px;
}

</style>

</head>

<body>

<div class="container">

<h2>PHP String Operations</h2>

<form method="POST">

Enter String
<input type="text" name="text" required>

<button type="submit">Process</button>

</form>

<?php
(function () {

if($_SERVER["REQUEST_METHOD"]=="POST"){

foreach (['text'] as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field]) || trim($_POST[$field]) === '') {
        echo "<div class='result' role='alert'>Please complete all fields using valid text.</div>";
        return;
    }
}

function escapeHtml($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$text=$_POST["text"];

/* String operations */

$upper=strtoupper($text);

$lower=strtolower($text);

$firstUpper=ucfirst($text);

$wordsUpper=ucwords($text);

$removeZeros=ltrim($text,"0");

$reverse=strrev($text);

$length=strlen($text);

$substring=substr($text,0,5);

echo "<div class='result'>";

echo "<b>Original String:</b> ".escapeHtml($text)." <br><br>";

echo "<b>Uppercase:</b> ".escapeHtml($upper)." <br>";

echo "<b>Lowercase:</b> ".escapeHtml($lower)." <br>";

echo "<b>First Character Uppercase:</b> ".escapeHtml($firstUpper)." <br>";

echo "<b>First Character of Each Word Uppercase:</b> ".escapeHtml($wordsUpper)." <br>";

echo "<b>Remove Leading Zeros:</b> ".escapeHtml($removeZeros)." <br>";

echo "<b>Reversed String:</b> ".escapeHtml($reverse)." <br>";

echo "<b>String Length:</b> $length <br>";

echo "<b>Substring (first 5 characters):</b> ".escapeHtml($substring)."";

echo "</div>";

}

})();
?>

</div>

</body>
</html>
