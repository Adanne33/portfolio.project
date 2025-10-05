<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Works</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>

<body>

  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>List of Works</h1>

    <a href="/works/create" class="btn-edit">Add New Work</a>
    <br><br>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Category</th>
          <th>Image</th>
          <th>Actions</th>
        </tr>
      </thead>

      <?php if (!empty($works)): ?>
        <tbody>
          <?php foreach ($works as $work): ?>
            <tr>
              <td><?= htmlspecialchars($work['id']); ?></td>
              <td><?= htmlspecialchars($work['title']); ?></td>
              <td><?= htmlspecialchars($work['category']); ?></td>
              <td>
  <?php if (!empty($work['image'])): ?>
    <img src="<?= htmlspecialchars($work['image']); ?>"

         alt="<?= htmlspecialchars($work['title']); ?>" 
         
         width="80"
         style="border:1px solid #ccc; padding:3px;">
  <?php else: ?>
    <span>No logo</span>
  <?php endif; ?>
</td>

              <td class="actions">
                <a href="/works/<?= $work['id']; ?>/edit" class="btn-edit">Edit</a>

                <form method="POST" action="/works/<?= htmlspecialchars($work['id']) ?>/delete" style="display:inline-block;">
                  <button type="submit" class="btn-delete">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php else: ?>
        <tbody>
          <tr>
            <td colspan="4" class="text-center">No works found.</td>
          </tr>
        </tbody>
      <?php endif; ?>
    </table>

  </div>

</body>
</html>



