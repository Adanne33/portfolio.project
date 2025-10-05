<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Work</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>
<body>
  
  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>Edit Work</h1>

    <form method="POST" action="/works/<?= htmlspecialchars($work['id']); ?>/update" enctype="multipart/form-data">
      
      <label for="title">Work Title</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($work['title']); ?>" required />

      <label for="category">Work Category</label>
      <input type="text" id="category" name="category" value="<?= htmlspecialchars($work['category']); ?>" required />

      <label for="image">Work Image</label>
      <input type="file" id="image" name="image" accept="image/*" />

      <?php if (!empty($work['image'])): ?>
        <p>
          <strong>Current Image:</strong><br>
          <img src="/storage/<?= htmlspecialchars($work['image']); ?>" 
               alt="<?= htmlspecialchars($work['title']); ?>" 
               width="120" />
        </p>
      <?php endif; ?>

      <button type="submit">Update</button>
    </form>

    <br>
    <a href="/works" class="btn-edit">&raquo; Go Back</a>
    
  </div>
</body>
</html>

