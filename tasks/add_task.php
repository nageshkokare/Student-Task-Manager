

<!-- new code -->
<?php
include "../includes/header.php";
include "../config/db.php";

if(!isset($_SESSION['user_id']))
{
header("Location: ../auth/login.php");
exit();
}

if(isset($_POST['add_task']))
{

$title = $_POST['title'];
$status = $_POST['status'];
$due_date = $_POST['due_date'];

$user_id = $_SESSION['user_id'];

$query = "INSERT INTO tasks (user_id,title,status,due_date)
VALUES ('$user_id','$title','$status','$due_date')";

mysqli_query($conn,$query);

header("Location: ../dashboard.php");
exit();
}
?>




<!-- <?php
include "../includes/header.php";
include "../config/db.php";

if(!isset($_SESSION['user_id']))
{
header("Location: ../auth/login.php");
exit();
}
?> -->







<div class="container">

<h2>Add New Task</h2>

<form method="POST">

<input type="text" name="title" placeholder="Task Title" required>

<textarea name="description" placeholder="Task Description"></textarea>

<select name="status">
<option value="Pending">Pending</option>
<option value="Completed">Completed</option>
</select>

<input type="date" name="due_date">

<button name="add_task">Add Task</button>

</form>

<br>

<a href="../dashboard.php">
<button type="button">View All Tasks</button>
</a>

</div>

<?php include "../includes/footer.php"; ?>