<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>
<body>
  
  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>Create Service</h1>

    <form method="POST" action="/services/store" enctype="multipart/form-data">

      <?php if(isset($_SESSION['error'])): ?>
          <div class="alert alert-danger"><?= $_SESSION['error'] ?> </div>
          <?php unset($_SESSION['error']);?>
      <?php endif; ?>

      <?php if(isset($_SESSION['success'])): ?>
          <div class="alert alert-success"><?= $_SESSION['success'] ?> </div>
          <?php unset($_SESSION['success']);?>
      <?php endif; ?>

      <label for="title">Title</label>
      <input type="text" id="title" name="title" required />

      <label for="description">Description</label>
      <input type="text" id="description" name="description" required />

      
      <button type="submit">Submit</button>
    </form>
    <br>

    <a href="/services" class="btn-edit">>> Go Back</a>
    
  </div>
</body>
</html>

