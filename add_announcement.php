<?php
session_start();
include("../config.php");
if(!isset($_SESSION['admin'])) header("Location: login.php");

if(isset($_POST['post'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $date = date("Y-m-d H:i:s");

    mysqli_query($conn, "INSERT INTO announcements(title, content, date) VALUES('$title','$content','$date')");
    $msg = "Announcement published.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Announcement - Isaac Arch</title>
</head>
<body style="font-family:Arial, sans-serif; margin:0;">

    <div style="padding:18px; border-bottom:1px solid #eee;">
        <a href="dashboard.php" style="color:#1f6feb; text-decoration:none;">⬅ Back to Dashboard</a>
    </div>

    <div style="max-width:700px; margin:30px auto; padding:20px; background:#fff; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.04);">
        <h2>Add Announcement</h2>

        <?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

        <form method="POST">
            <label>Title</label><br>
            <input type="text" name="title" required style="width:100%; padding:10px; margin:6px 0 12px 0;"><br>

            <label>Content</label><br>
            <textarea name="content" required style="width:100%; height:160px; padding:10px;"></textarea><br><br>

            <button type="submit" name="post" style="padding:10px 14px; background:#1f6feb; color:white; border:none; border-radius:4px;">Publish</button>
        </form>
    </div>

</body>
</html>