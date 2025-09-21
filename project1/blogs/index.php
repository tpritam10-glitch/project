<?php 
include '../database.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog Table</title>
  <link rel="stylesheet" href="blogs.css">
</head>
<body>
 <?php include './sidebar.php'; ?>
<div class="container">
   
  <div class="header">
    <h2>Blog Management</h2>
    <a href="./add.php" class="add-btn">+ Add Blog</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
        <th>Image</th>
      </tr>
    </thead>
    <tbody>
      <?php
     
        $sql = "SELECT id, title, description, image FROM blogs ORDER BY id ASC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc())
            {
                echo '<tr>';
                echo '<td data-label="ID">' . $row['id'] . '</td>';
                echo '<td data-label="Title">' . htmlspecialchars($row['title']) . '</td>';
                echo '<td data-label="Description">' . htmlspecialchars($row['description']) . '</td>';
                echo '<td data-label="Image"><img src="' . htmlspecialchars($row['image']) . '" alt="Blog Image" style="max-width: 100px;"></td>';
                echo '<td data-label="Actions" class="action-buttons">';
                echo '<a href="edit_blog.php?id=' . $row['id'] . '" class="edit-btn">Edit</a>';
                echo '<a href="delete_blog.php?id=' . $row['id'] . '" class="delete-btn" onclick="return confirm(\'Are you sure you want to delete this blog?\');">Delete</a>';
                echo '</td>';
                echo '</tr>';
            }
        } else{
            echo '<tr><td colspan="5" style="text-align:center;">No blogs found.</td></tr>';
        }
      ?>
      
    
    </tbody>
  </table>
</div>

</body>
</html>

