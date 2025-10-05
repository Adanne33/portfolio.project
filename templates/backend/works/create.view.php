<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add New Work</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>
<body>

  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>Add New Work</h1>

    <form method="POST" action="/works/store" enctype="multipart/form-data">
      <label for="title">Work Title</label>
      <input type="text" id="title" name="title" required />

      <label for="category">Category</label>
      <input type="text" id="category" name="category" required />
      
      <label for="image">Image</label>
      <input type="file" id="image" name="image" accept="image/*" required />



      <button type="submit" class="btn-edit">Save</button>
    </form>

    <br>
    <a href="/works" class="btn-edit"><< Back to Works</a>
  </div>
</body>
</html>



