<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - Companies</title>
  <link rel="stylesheet" href="/assets/backend/style.css">
</head>

<body>

  <?php require_once dirname(__DIR__, 3) . '/templates/backend/sidebar.view.php' ?>

  <div class="main">
    <h1>List of Companies</h1>

    <a href="/companies/create" class="btn-edit">Add New Company</a>
    <br><br>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Logo</th>
          <th>Actions</th>
        </tr>
      </thead>

      <?php if (!empty($companies)): ?>
        <tbody>
          <?php foreach ($companies as $company): ?>
            <tr>
              <td><?= htmlspecialchars($company['id']); ?></td>
              <td><?= htmlspecialchars($company['name']); ?></td>
              <td>
  <?php if (!empty($company['logo'])): ?>
    <img src="/storage/<?= htmlspecialchars($company['logo']); ?>" 
         alt="<?= htmlspecialchars($company['name']); ?>" 
         width="80"
         style="border:1px solid #ccc; padding:3px;">
  <?php else: ?>
    <span>No logo</span>
  <?php endif; ?>
</td>

              <td class="actions">
                <a href="/companies/<?= $company['id']; ?>/edit" class="btn-edit">Edit</a>

                <form method="POST" action="/companies/<?= htmlspecialchars($company['id']) ?>/delete" style="display:inline-block;">
                  <button type="submit" class="btn-delete">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php else: ?>
        <tbody>
          <tr>
            <td colspan="4" class="text-center">No companies found.</td>
          </tr>
        </tbody>
      <?php endif; ?>
    </table>

  </div>

</body>
</html>


