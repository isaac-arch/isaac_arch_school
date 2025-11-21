<?php
session_start();
include("../config.php");

if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = mysqli_real_escape_string($conn, $_POST['password']);

    $res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p' LIMIT 1");
    if(mysqli_num_rows($res) == 1){
        $_SESSION['admin'] = $u;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Isaac Arch</title>
</head>
<body style="font-family:Arial, sans-serif; background:#f1f5ff; margin:0;">

    <div style="max-width:360px; margin:70px auto; background:white; padding:20px; border-radius:6px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        <h2 style="margin:0 0 10px 0; text-align:center; color:#1f6feb;">Admin Portal</h2>

        <?php if(isset($error)) echo "<p style='color:red; text-align:center;'>$error</p>"; ?>

        <form method="POST">
            <label style="font-weight:bold;">Username</label><br>
            <input type="text" name="username" required style="width:100%; padding:10px; margin-top:6px; border:1px solid #ddd; border-radius:4px;"><br><br>

            <label style="font-weight:bold;">Password</label><br>
            <input type="password" name="password" required style="width:100%; padding:10px; margin-top:6px; border:1px solid #ddd; border-radius:4px;"><br><br>

            <button type="submit" name="login" style="width:100%; padding:10px; background:#1f6feb; color:white; border:none; border-radius:4px; cursor:pointer;">Login</button>
        </form>

        <p style="text-align:center; color:#777; margin-top:12px;">Use the default admin login in README</p>
    </div>

</body>
</html>