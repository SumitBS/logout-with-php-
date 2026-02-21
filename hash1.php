<?php
session_start();
if(!empty($_POST['logout']))
    {
    session_destroy();
    header("location:hash.php");
    exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    ECHO"WELLCOME TO TALKER <BR> ".$_SESSION["user"]. "<br>";
    echo $_SESSION["pass"]."<br>";
    echo $_SESSION["hash"]."<br>";
    ?>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
         <input type="submit" name="logout" value="logout"> 
    </form>
</body>
</html>