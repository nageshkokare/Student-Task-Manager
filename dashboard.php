


<!-- new code -->



<?php
include "includes/header.php";
include "config/db.php";

/* route protection */

if(!isset($_SESSION['user_id']))
{
header("Location: auth/login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM tasks WHERE user_id='$user_id'";
$result = mysqli_query($conn,$query);

?>

<div class="dashboard-container">

<div class="topbar">
<h2>Task Dashboard</h2>

<div>
<a href="tasks/add_task.php">Add Task</a> |
<a href="auth/logout.php">Logout</a>
</div>

</div>

<table>

<tr>
<th>Title</th>
<th>Status</th>
<th>Due Date</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['due_date']; ?></td>

<td class="actions">

<a href="tasks/edit_task.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="tasks/delete_task.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include "includes/footer.php"; ?>