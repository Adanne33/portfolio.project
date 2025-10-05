<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Testimonials</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
  <style>
    .actions .action-buttons {
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .btn-show {
      background: #2ecc71;
      color: #fff;
      padding: 5px 10px;
      border-radius: 4px;
      text-decoration: none;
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

    .btn-show:hover { background: #27ae60; }
    .btn-edit:hover { background: #2980b9; }
    .btn-delete:hover { background: #c0392b; }
  </style>
</head>

<body>
  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>List of Testimonials</h1>

    <a href="/testimonials/create" class="btn-edit">Create New Testimonial</a>
    <br><br>

    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Position</th>
          <th>Review</th>
          <th>Actions</th>
        </tr>
      </thead>

      <?php if (!empty($testimonials)): ?>
        <tbody>
          <?php foreach ($testimonials as $testimonial): ?>
            <tr>
              <td><?= htmlspecialchars($testimonial['name']) ?></td>
              <td><?= htmlspecialchars($testimonial['position']) ?></td>
              <td><?= htmlspecialchars($testimonial['review']) ?></td>
              <td class="actions">
                <div class="action-buttons">
                  <a href="/testimonials/<?= htmlspecialchars($testimonial['id']) ?>/show" class="btn-show">Show</a>
                  <a href="/testimonials/<?= htmlspecialchars($testimonial['id']) ?>/edit" class="btn-edit">Edit</a>
                  
                  <form method="POST" action="/testimonials/delete/<?= htmlspecialchars($testimonial['id']) ?>" style="display:inline;">
                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this testimonial?')">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php else: ?>
        <tbody>
          <tr>
            <td colspan="4" style="text-align:center;">No testimonials available.</td>
          </tr>
        </tbody>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>

