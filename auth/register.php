<!-- <?php
include "../config/db.php";

if(isset($_POST['register'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$query="INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

mysqli_query($conn,$query);

header("Location: login.php");

}
?>

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form> -->

<!-- new code -->
 <?php include "../includes/header.php"; ?>

<div class="container">

<h2>Create Account</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

<p style="text-align:center;margin-top:10px;">
Already have account?
<a href="login.php">Login</a>
</p>

</form>

</div>

<?php include "../includes/footer.php"; ?>