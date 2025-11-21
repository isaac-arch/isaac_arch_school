<?php
session_start();
include("../config.php");
if(!isset($_SESSION['admin'])) header("Location: login.php");

if(isset($_POST['save'])){
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $reg   = mysqli_real_escape_string($conn, $_POST['reg']);
    $clas  = mysqli_real_escape_string($conn, $_POST['class']);
    $age   = (int)$_POST['age'];

    mysqli_query($conn, "INSERT INTO students(name, reg_no, class, age) VALUES('$name','$reg','$clas','$age')");
    $msg = "Student added.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student - Isaac Arch</title>
</head>
<body style="font-family:Arial, sans-serif; margin:0; background:#fff;">

    <div style="padding:18px; border-bottom:1px solid #eee;">
        <a href="dashboard.php" style="color:#1f6feb; text-decoration:none;">⬅ Back to Dashboard</a>
    </div>

    <div style="max-width:700px; margin:30px auto; padding:20px; background:#f9fbff; border-radius:6px;">
        <h2>Add Student</h2>

        <?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

        <form method="POST">
            <label>Full Name</label><br>
            <input type="text" name="name" required style="width:100%; padding:10px; margin:6px 0 12px 0;"><br>

            <label>Registration No</label><br>
            <input type="text" name="reg" required style="width:100%; padding:10px; margin:6px 0 12px 0;"><br>

            <label>Class</label><br>
            <input type="text" name="class" required style="width:100%; padding:10px; margin:6px 0 12px 0;"><br>

            <label>Age</label><br>
            <input type="number" name="age" required style="width:100%; padding:10px; margin:6px 0 12px 0;"><br>

            <button type="submit" name="save" style="padding:10px 14px; background:#1f6feb; color:white; border:none; border-radius:4px;">Save Student</button>
        </form>
    </div>

</body>
</html>