<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add New Company</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>
<body>

  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>Add New Company</h1>

    <form method="POST" action="/companies/store" enctype="multipart/form-data">
      <label for="name">Company Name</label>
      <input type="text" id="name" name="name" required />

      <label for="logo">Logo</label>
      <input type="file" id="logo" name="logo" accept="image/*" required />

      <button type="submit" class="btn-edit">Save</button>
    </form>

    <br>
    <a href="/companies" class="btn-edit"><< Back to Companies</a>
  </div>
</body>
</html>

