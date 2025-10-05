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
    <h1>Create Testimonial</h1>

    <form method="POST" action="/testimonials/store" enctype="multipart/form-data">

      <?php if(isset($_SESSION['error'])): ?>
          <div class="alert alert-danger"><?= $_SESSION['error'] ?> </div>
          <?php unset($_SESSION['error']);?>
      <?php endif; ?>

      <?php if(isset($_SESSION['success'])): ?>
          <div class="alert alert-success"><?= $_SESSION['success'] ?> </div>
          <?php unset($_SESSION['success']);?>
      <?php endif; ?>

      <label for="name">Name</label>
      <input type="text" id="name" name="name" required />

      <label for="position">Position</label>
      <input type="text" id="position" name="position" required />

      <label for="review">Review</label>
      <textarea id="review" name="review" rows="4" required></textarea>

      <label for="photo">Photo</label>
      <input type="file" id="photo" name="photo" accept="image/*" />

      <button type="submit">Submit</button>
    </form>
    <br>

    <a href="/testimonials" class="btn-edit">>> Go Back</a>
    
  </div>
</body>
</html>
