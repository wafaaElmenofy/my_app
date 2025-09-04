<?php 
session_start();
require_once "db.php";
echo "<br>";


if($_SERVER['REQUEST_METHOD'] === "POST"){
    $uName = $_POST['username'];
    $uEmail = $_POST['email'];
    $uPass = password_hash($_POST['password'],PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password) VALUES ('$uName', '$uEmail', '$uPass')";

    if(mysqli_query($conn , $query)){
        echo "<p class='alert alert-success'>Registration completed successfully, Welcome $uName</p>";
    }
    else{
        echo "Something wrong";
    }
}else{
    "";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <form action="" method="POST" class="mt-3">
        <div class="form-group">
            <label>User Name</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">registration</button>
    </form>
</body>
</html>