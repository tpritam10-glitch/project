<?php
session_start();
include '../database.php';
    $errorfirst = '';
    $errorsecond = '';
    $errorthird = "";
    $errorfourth = "";
    $errorfive = "";
   
    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $_SESSION['firstname'] = $firstname = htmlspecialchars($_POST['firstname']);
        $_SESSION['lastname']= $lastname = htmlspecialchars( $_POST['lastname']);
        $_SESSION['email']= $email = htmlspecialchars($_POST['email']);
        $_SESSION['password']= $password = htmlspecialchars($_POST['password']);
        $_SESSION['gender']= $gender = htmlspecialchars($_POST['gender']);

        if($firstname == ''){
            $errorfirst = "The firstname is required";
        }
        else{
            echo $firstname;
        }
        if($lastname == ''){
            $errorsecond = "The lastname  is required";
        }
        else{
            echo $lastname;
        }
           if($password == ''){
             $errorthird = "Password  is required";
        }
        else{
            echo $password;
        }
         if($gender == ''){
            $errorfourth = "Gender is required";
        }
        else{
            echo $gender;
        }
        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errorfive = "Enter a valid Email";
        }
        if(!$firstname == '' && !$lastname == '' && !$gender == '' && !$password == '' && filter_var($email, FILTER_VALIDATE_EMAIL)){

            $sql = "INSERT INTO users (Firstname,Lastname,Email,Password,Gender) VALUES ('$firstname','$lastname','$email','$password','$gender')";
            $result = $conn->query($sql);
            if($result === TRUE){
                  $_SESSION['firstname'] = $firstname;
                  $_SESSION['lastname'] = $lastname;
                  $_SESSION['email'] = $email;
                  $_SESSION['password'] = $password;
                  $_SESSION['gender'] = $gender;
            
                    header("location: ./index.php");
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
        <?php include './sidebar.php'; ?>
        <div class="form-box" id="register-form">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                <h2>User Update</h2>
                <input type="text" id = "Firstname" name="firstname" placeholder="Firstname">
                <p style="color:red"><?php echo $errorfirst ?></p>
                <input type="text" id = "Lastname" name="lastname" placeholder="Lastname" >
                <p style="color:red"><?php echo $errorsecond ?></p>
                <input type="email" id = "id" name="email" placeholder="Email">
                <p style="color:red"><?php echo $errorfive ?></p>
                <input type="password" id = "Password" name="password" placeholder="Password">
                <p style="color:red"><?php echo $errorthird ?></p>
                <select name="gender" id="gender">
                    <option value="">Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="login.php" id="login">Login</a></p>
            </form>
    </div>
</div>

</body>
</html>