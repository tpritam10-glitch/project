<?php 
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'project1';


try{
$conn = new mysqli($servername,$username,$password,$dbname);
}catch(Exception $e)
{
 echo 'Connection failed ';
}
?>