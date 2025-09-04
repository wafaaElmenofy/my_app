<?php 
session_start();
require_once "db.php";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $uEmail = $_POST['email'];
    $uPass = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$uEmail'";

    $result = mysqli_query($conn , $query);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($uPass, $user['password'])){
        $_SESSION["user_id"] = $user["id"];
        header("Location:update.php");
    }
    else {
        echo "Something wrong";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <form action="" method="POST" class="mt-3">
       <div class="mb-3">
           <label class="form-label">Email</label>
           <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Log in</button>
    </form>
</body>


</html>