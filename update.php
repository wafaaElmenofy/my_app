<?php 
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])){
    die ("You must log in first.");
}

$id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn , $sql);
$user = mysqli_fetch_assoc($result);
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $userName = $_POST['username'];
    $pass = !empty($_POST['password'])?
    password_hash($_POST['password'], PASSWORD_DEFAULT):
    $user['password'];

    $query = "UPDATE users SET username='$userName', password='$pass' WHERE id=$id";
  
    if(mysqli_query($conn , $query)){
        echo '<p class="alert alert-success">Data has been modified.</p>';
        $user['username'] = $userName;
        $user['password'] = $pass;
    }
    else{
        echo "Some thing wrong";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <form action="" method="POST" class="mt-3">
        <div class="form-group">
            <label>User Name</label>
            <input type="text" name="username" class="form-control" value="<?= $user["username"] ?>" required>
        </div>
        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>