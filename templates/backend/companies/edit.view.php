<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Company</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>
<body>
  
  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>Edit Company</h1>

    <form method="POST" action="/companies/<?= htmlspecialchars($company['id']); ?>/update" enctype="multipart/form-data">
      
      <label for="name">Company Name</label>
      <input type="text" id="name" name="name" value="<?= htmlspecialchars($company['name']); ?>" required />

      <label for="logo">Company Logo</label>
      <input type="file" id="logo" name="logo" accept="image/*" />

      <?php if (!empty($company['logo'])): ?>
        <p>
          <strong>Current Logo:</strong><br>
          <img src="/storage/<?= htmlspecialchars($company['logo']); ?>" 
               alt="<?= htmlspecialchars($company['name']); ?>" 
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
