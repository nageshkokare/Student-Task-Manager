<!-- <?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$query);

$user=mysqli_fetch_assoc($result);

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];

header("Location: ../dashboard.php");

}else{

echo "Invalid Login";

}

}
?>

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form> -->


<!-- new code -->
 <?php
include "../config/db.php";
include "../includes/header.php";

if(isset($_POST['login']))
{

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1)
{
$user = mysqli_fetch_assoc($result);

$_SESSION['user_id'] = $user['id'];

header("Location: ../dashboard.php");
exit();
}
else
{
echo "Invalid login credentials";
}

}
?>

<div class="container">

<h2>Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p style="text-align:center; margin-top:15px;">
Don't have an account ?
<a href="register.php">Register</a>
</p>

</div>

<?php include "../includes/footer.php"; ?>