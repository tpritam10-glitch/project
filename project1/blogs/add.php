<?php
include '../database.php';
    $errorfirst = '';
    $errorsecond = '';
    $imagerror = '';
   
   
    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $title = htmlspecialchars($_POST['title']);
        $description = htmlspecialchars( $_POST['description']);
        $image = $_FILES['image'];
        $filename = $image['name'];
        $filepath = 'uploads/' . $filename;
        if(!isset($image['name'])){
            $imagerror = "Image is required";
        }


        if($title == ''){
            $errorfirst = "The title is required";
        }
        else{
            echo $title;
        }
        if($description == ''){
            $errorsecond = "The description  is required";
        }
        else{
            echo $description;
        }

        if($title && $description  && isset($image['name'])){
            if(move_uploaded_file($image['tmp_name'], $filepath)) {
                echo "file uploaded";

            $sql = "INSERT INTO blogs (title,description,image) VALUES ('$title','$description','$filepath')";
            $result = $conn->query($sql);
            if($result === TRUE){
                echo "New blog added successfully.";
                    header("location: index.php");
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
        <?php include './sidebar.php' ?>
        <div class="form-box" id="register-form">
            <form action="add.php" method="POST" enctype="multipart/form-data">
                <h2>Register</h2>
                <input type="text" id = "title" name="title" placeholder="Title">
                <p style="color:red"><?php echo $errorfirst ?></p>
                <input type="text" id = "description" name="description" placeholder="Description" >
                <p style="color:red"><?php echo $errorsecond ?></p>
                <input type="file" id = "image" name="image" >
                <p style="color:red"><?php echo $imagerror ?></p>
                <button type="submit">Add Blog</button>
               
            </form>
    </div>
</body>
</html>
