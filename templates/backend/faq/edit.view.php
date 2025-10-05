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
    <h1>Edit Faq</h1>
   <form method="POST" action="/faqs/update/<?= htmlspecialchars($faq['id']) ?>" enctype="multipart/form-data">
      <label for="question">Question</label>
      <input type="text" id="question" name="question" value="<?= htmlspecialchars($faq['question']); ?>" required />
      <label for="answer">Answer</label>
      <input type="text" id="answer" name="answer" value="<?= htmlspecialchars($faq['answer']); ?>" required />


     
      <button type="submit">Update</button>
    </form>
    </form>

    <br>

    <a href="/faqs" class="btn-edit">>> Go Back</a>
    
  </div>
</body>
</html>

