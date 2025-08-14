<html>
<head>
    <h1>PHP Name Form</h1>
</head>
<body>

<form method="get" onsubmit="validateForm()">
    <label for="firstname">First Name: </label>
    <input type="text" id="firstname" name="firstname">
    <br><br>
    <label for="lastname">Last Name: </label>
    <input type="text" id="lastname" name="lastname">
    <br><br>
    <button type="submit" value="submit">Send Name</button>
</form>

<br>
<a href="http://hackersite.com/cyberwarfare.html">
    <button>Return To Headquarters</button>
</a>
<br><br>

<?php

function sanitize_name($input) {
    return preg_replace("/[^a-zA-Z]/", "", $input);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = isset($_POST["firstname"]) ? htmlspecialchars($_POST["firstname"]) : '';
    $lastname = isset($_POST["lastname"]) ? htmlspecialchars($_POST["lastname"]) : '';

    echo "This is the user's first and last name found with POST method";
    echo "<br>";
    echo $firstname . " " . $lastname;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $firstname = isset($_GET["firstname"]) ? htmlspecialchars(sanitize_name($_GET["firstname"])) : '';
    $lastname = isset($_GET["lastname"]) ? htmlspecialchars(sanitize_name($_GET["lastname"])) : '';

    echo "This is the user's first and last name found with GET method";
    echo "<br>";
    echo $firstname . " " . $lastname;
}
?>

</body>
</html>
