<?php
session_start();
require_once 'inc/config.php';

// Staff authentication. TRAINING NOTE: passwords are stored and compared as raw
// MD5 on purpose so the recovered hash can be cracked in the Objective 4 lab. Never
// use this scheme outside the range.
if (!empty($_POST)) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5(mysqli_real_escape_string($conn, $_POST['password']));
    $result   = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' AND password = '$password'");
    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit();
    }
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <style>
    body { margin:0; font-family:Georgia,"Times New Roman",serif; background:#f4f7f9; color:#1b2a37; }
    .panel { max-width:380px; margin:90px auto; background:#fff; padding:24px; border:1px solid #d8e0e6; border-radius:5px; }
    .panel h2 { text-align:center; margin-top:0; color:#2f6f8f; }
    .field { margin-bottom:16px; }
    .field label { display:block; font-size:13px; color:#5a6b78; margin-bottom:4px; }
    .field input { width:100%; padding:8px; border:1px solid #d8e0e6; border-radius:3px; font:inherit; box-sizing:border-box; }
    .btn { width:100%; padding:9px; background:#2f6f8f; color:#fff; border:0; border-radius:3px; font:inherit; cursor:pointer; }
    .tag { text-align:center; color:#5a6b78; font-size:12px; margin-top:14px; }
  </style>
</head>
<body>
  <div class="panel">
    <h2>Admin Login</h2>
    <form action="" method="post">
      <div class="field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button class="btn" type="submit">Log in</button>
    </form>
    <div class="tag">Riverside Public Library - Staff Console</div>
    <center><p>__FLAG2__</p></center>
  </div>
</body>
</html>
