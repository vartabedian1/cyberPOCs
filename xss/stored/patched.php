<!DOCTYPE html>
<html>
<head>
    <h1 style="color: azure;">Blog</h1>
</head>

<body style="background-color:#202020;">
    <form action="patched_connect.php" method="post">
        <input type="text" name="username" placeholder="username" required> <br><br>
        <textarea name="comment" id="" cols="30" rows="10" placeholder="Enter your comment..." required></textarea>
        <br>
        <button type="submit" name="submit">Submit Comment</button>
        <br>
    </form>
    
    <h1 style="color: azure;">Comments</h1>
</body>

<?php

session_start();

$connect = mysqli_connect("localhost","root","","commentdb");

$query = 'SELECT * FROM comments';
$result = mysqli_query($connect, $query);

while( $record = mysqli_fetch_assoc($result) )
{
    echo "<table>";
        echo "<tr>";
            echo "<td>".$record["username"]."</td>";
            echo "<td>".$record["user_comment"]."</td>";
        echo "</tr>";
    echo "</table>";
}

?>
<br>
<a href="http://hackersite.com/cyberwarfare.html">
    <button>Return To Headquarters</button>
</a>
</html>

<style>
    table,th,td {
        border: solid 1px black;
        border-collapse: collapse;
        padding: 15px;
        border-color: blueviolet;
        color:azure;
    }
</style>
