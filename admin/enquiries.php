<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if (isset($_GET['done'])) {
    $id = (int) $_GET['done'];
    $stmt = db()->prepare("UPDATE enquiries SET status = 'Done' WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Enquiry marked as done.');
    redirect('enquiries.php');
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = db()->prepare('DELETE FROM enquiries WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Enquiry deleted.');
    redirect('enquiries.php');
}

$enquiries = db()->query('SELECT * FROM enquiries ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/_header.php';
?>
<h1 class="h3 mb-3">Enquiries</h1>
<section class="admin-panel">
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Message</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($enquiries as $row): ?>
        <tr>
          <td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['phone']) ?></td><td><?= e($row['message']) ?></td><td><?= e($row['status']) ?></td>
          <td><a class="btn btn-sm btn-outline-success" href="?done=<?= e($row['id']) ?>">Done</a> <a class="btn btn-sm btn-outline-danger" href="?delete=<?= e($row['id']) ?>" onclick="return confirm('Delete this enquiry?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
