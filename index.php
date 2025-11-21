<?php
include("config.php");

// fetch announcements
$ann = mysqli_query($conn, "SELECT * FROM announcements ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Isaac Arch International School</title>
</head>
<body style="font-family:Arial, sans-serif; margin:0; background:#f7f9fb;">

    <div style="background:#1f6feb; color:white; padding:30px 20px; text-align:center;">
        <h1 style="margin:0; font-size:28px;">Isaac Arch International School</h1>
        <p style="margin:6px 0 0 0;">Abuja, Nigeria</p>
    </div>

    <div style="width:90%; max-width:1000px; margin:30px auto;">
        <div style="display:flex; gap:20px; flex-wrap:wrap;">
            <div style="flex:2; min-width:280px; background:white; padding:20px; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
                <h2 style="margin-top:0;">Welcome</h2>
                <p>Welcome to the Isaac Arch International School offline portal prototype. This site demonstrates a frontend and admin backend you can run on XAMPP locally.</p>
                <p><a href="about.php" style="text-decoration:none; color:#1f6feb;">About us</a> | <a href="contact.php" style="text-decoration:none; color:#1f6feb;">Contact</a> | <a href="portal/login.php" style="text-decoration:none; color:#1f6feb;">Admin Portal</a></p>
            </div>

            <div style="flex:1; min-width:240px;">
                <div style="background:white; padding:16px; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
                    <h3 style="margin:0 0 10px 0;">Latest Announcements</h3>
                    <?php if(mysqli_num_rows($ann) == 0){ ?>
                        <p style="color:#666;">No announcements yet.</p>
                    <?php } else { while($a = mysqli_fetch_assoc($ann)) { ?>
                        <div style="border-bottom:1px solid #eee; padding:8px 0;">
                            <strong style="display:block;"><?php echo htmlspecialchars($a['title']); ?></strong>
                            <small style="color:#777;"><?php echo htmlspecialchars($a['date']); ?></small>
                            <p style="margin:6px 0 0 0; color:#444;"><?php echo nl2br(htmlspecialchars(substr($a['content'],0,120))); ?>...</p>
                        </div>
                    <?php } } ?>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:center; padding:20px; color:#777;">
        &copy; <?php echo date("Y"); ?> Isaac Arch International School, Abuja Nigeria
    </div>

</body>
</html>