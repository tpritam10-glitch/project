<?php 
include 'database.php';
session_start();
    $firsterror = '';
    $seconderror = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $_SESSION['email'] = $email = htmlspecialchars($_POST['email']);
    $_SESSION['password'] = $password = htmlspecialchars($_POST['password']);

  
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $firsterror = "Enter a valid email";
    }
    if($password == ''){
        $seconderror = "Password is required";
    } else{
      echo $password;
      if(filter_var($email, FILTER_VALIDATE_EMAIL)  && !$password == ''){
        $sql = "SELECT * FROM users WHERE Email='$email' AND Password='$password'";
        $results= $conn->query($sql);
        $row=$results->fetch_assoc();
        if(isset($row)){
            $_SESSION['email'] = $email;
            $_SESSION['password'] = $password;
            header("location: dashboard.php");
        }
      }
}  
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-box" id="login-form">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                <h2>Login</h2>
                <input type="email" name="email" placeholder="Email">
                <p style="color:red;"><?php echo $firsterror ?></p>
                <input type="password" name="password" placeholder="Password">
                <p style="color:red;"><?php echo $seconderror ?></p>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="register.php" id="register">Register</a></p>
            </form>
    </div>
</body>
</html>