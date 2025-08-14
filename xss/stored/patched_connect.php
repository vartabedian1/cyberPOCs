<html>
<?php 

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        if (isset($_POST['username']) && isset($_POST['comment'])) {
            $username = htmlspecialchars($_POST['username']);
            $user_comment = htmlspecialchars($_POST['comment']);
            
            
            if (!empty($username) && !empty($user_comment)) {
                
                $conn = new mysqli('localhost','root','','commentdb');
                
                if($conn->connect_error){
                    die('Connection Failed : '.$conn->connect_error);
                } else {
                    $stmt = $conn->prepare("insert into comments(username, user_comment) values(?,?)");
                    $stmt->bind_param("ss",$username,$user_comment);
                    
                    if($stmt->execute()){
                        echo "<h1 style='color:azure;'>Comment Submitted Successfully!</h1>";
                    } else {
                        echo "<h1 style='color:red;'>Error submitting comment: " . $stmt->error . "</h1>";
                    }
                    
                    $stmt->close();
                    $conn->close();
                }
            }
        }
    }
?>

<body>

<a href="patched.php">
    <button>Return</button>
</a>

</body>
</html>

<style>
    body{
        background-color:#202020;
    }
    
</style>