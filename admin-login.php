 <?php
session_start();
error_reporting(E_ALL);
//$email=$_POST['em'];
//$password=$_POST['pass'];

$db=mysqli_connect('localhost','root','','project 1');

if(isset($_POST['submit']))
{
    $email = mysqli_real_escape_string($db, $_POST['email']);
  $password = mysqli_real_escape_string($db, $_POST['password']);

 
  	$password = md5($password);

  	$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
  	$results = mysqli_query($db, $query);

  	if (mysqli_num_rows($results) == 1) {
  	  $_SESSION['email'] = $email;
  	  $_SESSION['success'] = "You are now logged in";
  	  include('adminpanel.html');
  	}
    else {
  		echo"Wrong Email/Password combination";
  	}
}
?>