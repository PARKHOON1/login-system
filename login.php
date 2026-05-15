<?php
session_start();

$conn = new mysqli("localhost", "root", "", "student_login");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
        }
        else{
            echo "Wrong Password";
        }
    }
    else{
        echo "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>User Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" id="password" name="password" placeholder="Password" required>

<input type="checkbox" onclick="showPassword()"> Show Password

<button name="login">Login</button>

</form>

</div>

<script>
function showPassword(){

    var x = document.getElementById("password");

    if(x.type === "password"){
        x.type = "text";
    }
    else{
        x.type = "password";
    }
}
</script>

</body>
</html>
