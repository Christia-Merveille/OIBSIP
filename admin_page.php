<?php 

session_start();
if (!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>
     <link rel="stylesheet" href="login.css" />
</head>
<body>

<header>
<div class="header"><h1>Welcome to Admin page </h1></div>
<div  class="header" ><span><?=$_SESSION['name']; ?> <span>
    <button onclick="window.location.href='logout.php'"> Logout</button>
</div>   
    </header>

<div class="container2">
    <div class="container-right"><h1>Secure Page</h1> <p>A secure page uses HTTPS (HyperText Transfer Protocol Secure) <br> with an SSL/TLS certificate, shown by a padlock icon in the browser's 
    <br> address bar, meaning your data (like passwords, credit cards) is encrypted 
    <br> for safe transmission, preventing eavesdropping and attacks</p></div>

 <img src="images/icon1.png" alt="icon" width="35%">

</div>

    <footer> 
      <div class="footer"> &copy; 2025 Christia Merveille Bonda</div>
    </footer>


    
</body>
</html>