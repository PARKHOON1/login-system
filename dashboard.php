<?php
session_start();

if(!isset($_SESSION['fullname'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Welcome</h1>

<h2>
<?php echo $_SESSION['fullname']; ?>
</h2>

<p>You have successfully logged into the system.</p>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

</body>
</html>
