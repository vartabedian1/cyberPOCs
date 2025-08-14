<!DOCTYPE html>
<html>

<head>

<h1 style="color: azure;">All Comments</h1>

</head>

<body style="background-color:#202020;">

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        if (isset($_POST['username']) && isset($_POST['comment'])) {
            $username = $_POST['username'];
            $user_comment = $_POST['comment'];
            
            
            if (!empty($username) && !empty($user_comment)) {
               
                $conn = new mysqli('localhost','root','','commentdb');
                
                if($conn->connect_error){
                    die('Connection Failed : '.$conn->connect_error);
                } else {
                    $stmt = $conn->prepare("insert into comments (username, user_comment) values(?,?)");
                    $stmt->bind_param("ss", $username, $user_comment);
                    
                    if($stmt->execute()){
                        echo "<h1 style='color:azure;'>Comment Submitted Successfully!</h1>";
                    } else {
                        echo "<h1 style='color:red;'>Error submitting comment: " . $stmt->error . "</h1>";
                    }
                    
                    $stmt->close();
                    $conn->close();
                }
            } else {
                echo "<h1 style='color:red;'>Username and comment are required!</h1>";
            }
        } else {
            echo "<h1 style='color:red;'>Missing required fields!</h1>";
        }
    } else {
        echo "<h1 style='color:red;'>Invalid request method!</h1>";
    }
?>
    <br>
    <a href="vulnerable.php">
        <button>Return To Vulnerable</button>
    </a>
    <a href="patched.php">
        <button>Return To Patched</button>
    </a>

</body>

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