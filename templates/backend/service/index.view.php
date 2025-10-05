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
    <h1>List of Services</h1>

    <a href="/services/create" class="btn-edit">Create New Services</a>

    <br> <br>
    

    <table>
      <thead>
        <tr>
          
          <th>Title</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      
      <?php if (!empty($services)): ?>
        <tbody>
          <?php foreach ($services as $index => $service): ?>
            <tr>
              <td><?= htmlspecialchars($service['title']) ?></td>
              <td><?= htmlspecialchars($service['description']) ?></td>
              
              <td class="actions">
                
                <a href="/services/<?= htmlspecialchars($service['id']) ?>/edit" class="btn-edit">Edit</a>
                
                

              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      <?php endif; ?>
    </table>
    

  </div>
</body>


</html>

