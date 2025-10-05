<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - FAQs</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
  <style>
    /* Ensure buttons align side by side */
    .actions .action-buttons {
      display: flex;
      gap: 8px; /* space between buttons */
      align-items: center;
    }

    .btn-edit {
      background: #3498db;
      color: #fff;
      padding: 5px 10px;
      border-radius: 4px;
      text-decoration: none;
    }

    .btn-delete {
      background: #e74c3c;
      color: #fff;
      padding: 5px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .btn-edit:hover {
      background: #2980b9;
    }

    .btn-delete:hover {
      background: #c0392b;
    }
  </style>
</head>

<body>

  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>List of FAQs</h1>

    <a href="/faqs/create" class="btn-edit">Create New FAQ</a>

    <br><br>

    <table>
      <thead>
        <tr>
          <th>Question</th>
          <th>Answer</th>
          <th>Actions</th>
        </tr>
      </thead>

      <?php if (!empty($faqs)): ?>
        <tbody>
          <?php foreach ($faqs as $faq): ?>
            <tr>
              <td><?= htmlspecialchars($faq['question']) ?></td>
              <td><?= htmlspecialchars($faq['answer']) ?></td>
              <td class="actions">
                <div class="action-buttons">
                  <!-- Edit -->
                  <a href="/faqs/<?= htmlspecialchars($faq['id']) ?>/edit" class="btn-edit">Edit</a>
                  
                  <!-- Delete -->
                  <form method="POST" action="/faqs/delete/<?= htmlspecialchars($faq['id']) ?>" style="display:inline;">
                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this FAQ?')">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php else: ?>
        <tbody>
          <tr>
            <td colspan="3" style="text-align:center;">No FAQs available.</td>
          </tr>
        </tbody>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>

