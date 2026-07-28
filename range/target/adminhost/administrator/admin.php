<?php
session_start();
require_once 'inc/config.php';

if (empty($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Add a catalog entry with a cover image. TRAINING NOTE: the upload keeps the
// client-supplied extension and runs no type check - this is the Objective 5
// unrestricted-upload lab. The stored path is handed back as the book's image.
$notice = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title       = $_POST["title"]       ?? "";
    $author      = $_POST["author"]      ?? "";
    $description = $_POST["description"] ?? "";

    $uploadDir = "uploads/";
    $original  = basename($_FILES["image"]["name"]);
    $ext       = pathinfo($original, PATHINFO_EXTENSION);
    $stored    = $uploadDir . md5(uniqid("", true) . $original) . "." . $ext;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $stored)) {
        $imageUrl = "http://" . $_SERVER["HTTP_HOST"] . "/administrator/" . $stored;
        $insert = $conn->prepare("INSERT INTO bookstore.books (title, author, image, description) VALUES (?, ?, ?, ?)");
        $insert->bind_param("ssss", $title, $author, $imageUrl, $description);
        $notice = $insert->execute() ? "Book added to the catalog." : ("Error: " . $insert->error);
        $insert->close();
    } else {
        $notice = "The cover image could not be uploaded.";
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Add Book</title>
  <style>
    body { margin:0; font-family:Georgia,"Times New Roman",serif; background:#f4f7f9; color:#1b2a37; }
    .wrap { max-width:560px; margin:30px auto; background:#fff; padding:24px; border:1px solid #d8e0e6; border-radius:5px; }
    .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
    .top h2 { margin:0; color:#2f6f8f; }
    .field { margin-bottom:16px; }
    .field label { display:block; font-size:13px; color:#5a6b78; margin-bottom:4px; }
    .field input, .field textarea { width:100%; padding:8px; border:1px solid #d8e0e6; border-radius:3px; font:inherit; box-sizing:border-box; }
    .btn { padding:9px 16px; background:#2f6f8f; color:#fff; border:0; border-radius:3px; font:inherit; cursor:pointer; }
    .btn.logout { background:#a23b3b; text-decoration:none; }
    .notice { margin-bottom:14px; color:#2f6f8f; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h2>Add Book</h2>
      <a class="btn logout" href="logout.php">Log out</a>
    </div>
    <?php if ($notice) echo "<p class=\"notice\">" . htmlspecialchars($notice) . "</p>"; ?>
    <form action="" method="post" enctype="multipart/form-data">
      <div class="field"><label>Title</label><input type="text" name="title" required></div>
      <div class="field"><label>Author</label><input type="text" name="author" required></div>
      <div class="field"><label>Description</label><textarea name="description" rows="4"></textarea></div>
      <div class="field"><label>Cover image</label><input type="file" name="image"></div>
      <button class="btn" type="submit">Add to catalog</button>
    </form>
    <center><p>__FLAG4__</p></center>
  </div>
</body>
</html>
