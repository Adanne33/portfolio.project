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
    <h1>Edit Social Text</h1>
    <br>  <br>

     <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?> </div>
        <?php unset($_SESSION['error']);?>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?> </div>
        <?php unset($_SESSION['success']);?>
    <?php endif; ?>

    <form method="POST" action="/social/update/<?= htmlspecialchars($social['id']) ?>" >
      <label for="facebook">Facebook</label>
      <input type="text" id="facebook" name="facebook" value="<?= htmlspecialchars($social['facebook']); ?>" required />

      <label for="twitter">Twitter</label>
      <input type="text" id="twitter" name="twitter" value="<?= htmlspecialchars($social['twitter']); ?>" required />

      <label for="github">Github</label>
      <input type="text" id="github" name="github" value="<?= htmlspecialchars($social['github']); ?>" required />

      <label for="linkedin">Linkedin</label>
      <input type="text" id="linkedin" name="linkedin" value="<?= htmlspecialchars($social['linkedin']); ?>" required />

      <label for="instagram">Instagram</label>
      <input type="text" id="instagram" name="instagram" value="<?= htmlspecialchars($social['instagram']); ?>" required />




      <button type="submit">Update</button>
    </form>
    
  </div>
</body>
</html>
