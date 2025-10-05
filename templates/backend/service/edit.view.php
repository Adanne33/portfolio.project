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
    <h1>Edit Service</h1>
   <form method="POST" action="/services/update/<?= htmlspecialchars($service['id']) ?>" enctype="multipart/form-data">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($service['title']); ?>" required />
      <label for="description">Description</label>
      <input type="text" id="description" name="description" value="<?= htmlspecialchars($service['description']); ?>" required />


      
      
      <button type="submit">Update</button>
    </form>
    </form>

    <br>

    <a href="/services" class="btn-edit">>> Go Back</a>
    
  </div>
</body>
</html>

