<?php require_once 'inc/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Riverside Public Library - Book Detail</title>
  <?php require_once 'inc/header.php'; ?>
</head>
<body>
<header class="site">
  <div class="name">Riverside Public Library</div>
  <div class="tag">Online Catalog</div>
</header>

<div class="wrap">
  <h2>Book Detail</h2>
  <?php
  // TRAINING TARGET: the id value is concatenated straight into the SQL with no
  // binding or escaping. This is the Objective 3 injection point - a single quote
  // breaks the query and the raw database error is printed.
  $id     = isset($_GET['id']) ? $_GET['id'] : '';
  $lookup = $conn->query("SELECT * FROM books WHERE id = $id LIMIT 1");

  if ($lookup === false) {
      echo "<p>Database error: " . $conn->error . "</p>";
  } else {
      $book = $lookup->fetch_assoc();
      if ($book) {
          $img = $book['image'];
          $src = (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) ? $img : 'img/' . $img;
          echo '<img class="cover" src="' . htmlspecialchars($src) . '" alt="" width="200">';
          echo "<h3>" . htmlspecialchars($book['title']) . "</h3>";
          echo "<p>Author: " . htmlspecialchars($book['author']) . "</p>";
          echo "<p>" . htmlspecialchars($book['description']) . "</p>";
          echo "<p>Catalog ID: " . htmlspecialchars($book['id']) . "</p>";
      } else {
          echo "<p>That title is not in the catalog.</p>";
      }
  }
  $conn->close();
  ?>
  <p><a class="btn" href="index.php">Back to catalog</a></p>
</div>
<?php require_once 'inc/footer.php'; ?>
</body>
</html>
