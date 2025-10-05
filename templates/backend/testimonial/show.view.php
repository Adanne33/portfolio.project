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
    <h1>Testimonial Detail</h1>

    <div class="show-details">
      <h2>Testimonial Details</h2>
      <p><strong>Name:</strong> <?= htmlspecialchars($testimonial['name']); ?></p>
      <p><strong>Position:</strong> <?= htmlspecialchars($testimonial['position']);?></p>
      <p><strong>Review:</strong> <?= htmlspecialchars($testimonial['review']);?></p>
      <p><strong>Photo:</strong><br><img src="http://localhost/portfolio-project/storage/<?= htmlspecialchars($testimonial["photo"]); ?>" alt="" /></p>
    </div>

    <br>

    <a href="/testimonials" class="btn-edit">>> Go Back</a>

  </div>
</body>
</html>
