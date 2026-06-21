<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$edit = null;
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = db()->prepare('DELETE FROM plans WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Plan deleted.');
    redirect('plans.php');
}

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = db()->prepare('SELECT * FROM plans WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $features = trim($_POST['features'] ?? '');

    if ($id > 0) {
        $stmt = db()->prepare('UPDATE plans SET title=?, price=?, duration=?, features=? WHERE id=?');
        $stmt->bind_param('sdssi', $title, $price, $duration, $features, $id);
        $stmt->execute();
        flash('Plan updated.');
    } else {
        $stmt = db()->prepare('INSERT INTO plans(title,price,duration,features) VALUES(?,?,?,?)');
        $stmt->bind_param('sdss', $title, $price, $duration, $features);
        $stmt->execute();
        flash('Plan added.');
    }
    redirect('plans.php');
}

$plans = db()->query('SELECT * FROM plans ORDER BY price')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/_header.php';
?>
<h1 class="h3 mb-3">Plans</h1>
<section class="admin-panel mb-4">
  <h2 class="h5 mb-3"><?= $edit ? 'Edit Plan' : 'Add Plan' ?></h2>
  <form method="post" class="row g-3">
    <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <div class="col-md-3"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= e($edit['title'] ?? '') ?>" required></div>
    <div class="col-md-3"><label class="form-label">Price</label><input class="form-control" type="number" step="0.01" name="price" value="<?= e($edit['price'] ?? '') ?>" required></div>
    <div class="col-md-3"><label class="form-label">Duration</label><input class="form-control" name="duration" value="<?= e($edit['duration'] ?? '') ?>" required></div>
    <div class="col-md-3"><label class="form-label">Features</label><input class="form-control" name="features" value="<?= e($edit['features'] ?? '') ?>" required></div>
    <div class="col-12"><button class="btn btn-warning"><?= $edit ? 'Update Plan' : 'Add Plan' ?></button></div>
  </form>
</section>
<section class="admin-panel">
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>Title</th><th>Price</th><th>Duration</th><th>Features</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($plans as $plan): ?>
        <tr>
          <td><?= e($plan['title']) ?></td><td>Rs <?= e(number_format((float) $plan['price'], 0)) ?></td><td><?= e($plan['duration']) ?></td><td><?= e($plan['features']) ?></td>
          <td><a class="btn btn-sm btn-outline-light" href="?edit=<?= e($plan['id']) ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="?delete=<?= e($plan['id']) ?>" onclick="return confirm('Delete this plan?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
