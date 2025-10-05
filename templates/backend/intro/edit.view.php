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
    <h1>Edit Intro Text</h1>
    <br>  <br>

     <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?> </div>
        <?php unset($_SESSION['error']);?>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?> </div>
        <?php unset($_SESSION['success']);?>
    <?php endif; ?>

    <form method="POST" action="/intro/update/<?= htmlspecialchars($intro['id']) ?>" >
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="<?= htmlspecialchars($intro['title']); ?>" required />

      <label for="description">Description</label>
      <input type="text" id="description" name="description" value="<?= htmlspecialchars($intro['description']); ?>" required />

      <button type="submit">Update</button>
    </form>
    
  </div>
</body>
</html>
