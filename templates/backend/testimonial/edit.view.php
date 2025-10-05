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
    <h1>Edit Testimonial</h1>
   <form method="POST" action="/testimonials/update/<?= htmlspecialchars($testimonial['id']) ?>" enctype="multipart/form-data">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($testimonial['name']); ?>" required />
      <label for="position">Position</label>
      <input type="text" id="position" name="position" value="<?= htmlspecialchars($testimonial['position']); ?>" required />


      <label for="review">Review</label>
      <textarea id="review" name="review" rows="4"  required><?= htmlspecialchars($testimonial['review']); ?></textarea>

      <label for="photo">Photo</label>
      <input type="file" id="photo" name="photo" accept="image/*" />

      <p><strong>Current Photo:</strong><br><img src="http://localhost/portfolio-project/storage/<?= htmlspecialchars($testimonial["photo"]); ?>" alt="John Doe" /></p>

      <button type="submit">Update</button>
    </form>
    </form>

    <br>

    <a href="/testimonials" class="btn-edit">>> Go Back</a>
    
  </div>
</body>
</html>
