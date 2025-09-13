<?php
session_start();
include "db.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit();
}

if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE users SET status='Approved' WHERE id=$id");
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("UPDATE users SET status='Rejected' WHERE id=$id");
}

$result = $conn->query("SELECT * FROM users WHERE role='student'");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
  <a href="index.html">Home</a>
  <a href="logout.php">Logout</a>
</nav>
<h2 style="text-align:center; margin-top:20px;">Admin Dashboard</h2>
<table>
<tr>
  <th>Name</th>
  <th>Email</th>
  <th>Course</th>
  <th>Document</th>
  <th>Status</th>
  <th>Action</th>
</tr>
<?php while($row = $result->fetch_assoc()) { ?>
<tr>
  <td><?= $row['fullname'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['course'] ?></td>
  <td><a href="<?= $row['document'] ?>" target="_blank">View</a></td>
  <td><?= $row['status'] ?></td>
  <td>
    <a href="admin.php?approve=<?= $row['id'] ?>"><button style="background:green; padding:5px 10px;">Approve</button></a>
    <a href="admin.php?reject=<?= $row['id'] ?>"><button style="background:red; padding:5px 10px;">Reject</button></a>
  </td>
</tr>
<?php } ?>
</table>
</body>
</html>
