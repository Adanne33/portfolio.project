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
    <h1>Contact Messages</h1>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error'] ?> </div>
        <?php unset($_SESSION['error']);?>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success'] ?> </div>
        <?php unset($_SESSION['success']);?>
    <?php endif; ?>

    <?php if (!empty($contacts)): ?>
        <?php foreach ($contacts as $index => $contact): ?>
            <?php if ($index % 2 === 0): ?>
                <div class="contact-row">
            <?php endif; ?>

            <div class="contact-card">
                <div class="show-details">
                    <h2><?= htmlspecialchars($contact['first_name']); ?> <?= htmlspecialchars($contact['last_name']);?></h2>
                    <p><strong>First Name:</strong> <?= htmlspecialchars($contact['first_name']); ?></p>
                    <p><strong>Last Name:</strong> <?= htmlspecialchars($contact['last_name']);?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($contact['email']);?></p>
                    <p><strong>Message:</strong> <?= htmlspecialchars($contact['message']);?> </p>
                </div>
                <form method="POST" action="/contacts/delete/<?= htmlspecialchars($contact['id']) ?>">
                    <button type="submit" class="btn-delete">Delete</button>
                </form>
            </div>

            <?php if ($index % 2 === 1 || $index === count($contacts) - 1): ?>
                </div> <!-- close contact-row -->
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>



  </div>
</body>
</html>
