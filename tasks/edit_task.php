<?php
include "../includes/header.php";
include "../config/db.php";

/* route protection */

if(!isset($_SESSION['user_id'])){
header("Location: ../auth/login.php");
exit();
}

/* task id */

$id = $_GET['id'];

/* fetch task */

$query = "SELECT * FROM tasks WHERE id='$id'";
$result = mysqli_query($conn,$query);
$task = mysqli_fetch_assoc($result);

/* update task */

if(isset($_POST['update'])){

$title = $_POST['title'];
$status = $_POST['status'];
$due_date = $_POST['due_date'];

$update = "UPDATE tasks SET
title='$title',
status='$status',
due_date='$due_date'
WHERE id='$id'";

mysqli_query($conn,$update);

header("Location: ../dashboard.php");
exit();
}
?>

<div class="form-container">

<h2>Edit Task</h2>

<form method="POST">

<label>Task Title</label>
<input type="text" name="title" value="<?php echo $task['title']; ?>" required>

<label>Status</label>
<select name="status">

<option value="Pending"
<?php if($task['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Completed"
<?php if($task['status']=="Completed") echo "selected"; ?>>
Completed
</option>

</select>

<label>Due Date</label>
<input type="date" name="due_date" value="<?php echo $task['due_date']; ?>">

<button name="update">Update Task</button>

</form>

<a class="back-btn" href="../dashboard.php">Back to Dashboard</a>

</div>

<?php include "../includes/footer.php"; ?>