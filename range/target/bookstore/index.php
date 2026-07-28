<?php require_once 'inc/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Riverside Public Library - Catalog</title>
  <?php require_once 'inc/header.php'; ?>
</head>
<body>
<header class="site">
  <div class="name">Riverside Public Library</div>
  <div class="tag">Online Catalog</div>
</header>

<div class="wrap">
  <h2>List of Books</h2>
  <table class="catalog">
    <thead>
      <tr><th>ID</th><th>Title</th><th>Author</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php
      $rows = $conn->query("SELECT id, title, author FROM books");
      if ($rows && $rows->num_rows > 0) {
          while ($book = $rows->fetch_assoc()) {
              $id     = (int)$book['id'];
              $title  = htmlspecialchars($book['title']);
              $author = htmlspecialchars($book['author']);
              echo "<tr><td>$id</td><td>$title</td><td>$author</td>"
                 . "<td><a href=\"detail.php?id=$id\">View details</a></td></tr>";
          }
      } else {
          echo "<tr><td colspan=\"4\">The catalog is empty.</td></tr>";
      }
      $conn->close();
      ?>
    </tbody>
  </table>
</div>
<!-- __FLAG1__ -->
<?php require_once 'inc/footer.php'; ?>
</body>
</html>
