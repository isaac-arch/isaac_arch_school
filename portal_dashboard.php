<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
include("../config.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Isaac Arch</title>
</head>
<body style="font-family:Arial, sans-serif; background:#fff; margin:0;">

    <div style="background:#1f6feb; color:white; padding:14px 20px;">
        <h2 style="margin:0;">Admin Dashboard</h2>
    </div>

    <div style="max-width:1000px; margin:20px auto; padding:10px;">
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong> | <a href="logout.php" style="color:#1f6feb; text-decoration:none;">Logout</a></p>

        <div style="display:flex; gap:16px; flex-wrap:wrap;">
            <a href="add_student.php" style="text-decoration:none;">
                <div style="padding:14px; border-radius:6px; background:#f5f8ff; border:1px solid #e7efff;">➕ Add Student</div>
            </a>

            <a href="view_students.php" style="text-decoration:none;">
                <div style="padding:14px; border-radius:6px; background:#f5f8ff; border:1px solid #e7efff;">📋 View Students</div>
            </a>

            <a href="add_announcement.php" style="text-decoration:none;">
                <div style="padding:14px; border-radius:6px; background:#f5f8ff; border:1px solid #e7efff;">📢 Add Announcement</div>
            </a>

            <a href="view_announcements.php" style="text-decoration:none;">
                <div style="padding:14px; border-radius:6px; background:#f5f8ff; border:1px solid #e7efff;">📰 View Announcements</div>
            </a>
        </div>
    </div>

</body>
</html>