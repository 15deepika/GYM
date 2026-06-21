<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$edit = null;
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = db()->prepare('DELETE FROM members WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Member deleted.');
    redirect('members.php');
}

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = db()->prepare('SELECT * FROM members WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $plan = trim($_POST['plan'] ?? '');
    $status = trim($_POST['status'] ?? 'Active');
    $joined = trim($_POST['joined_on'] ?? date('Y-m-d'));

    if ($id > 0) {
        $stmt = db()->prepare('UPDATE members SET name=?, email=?, phone=?, plan=?, status=?, joined_on=? WHERE id=?');
        $stmt->bind_param('ssssssi', $name, $email, $phone, $plan, $status, $joined, $id);
        $stmt->execute();
        flash('Member updated.');
    } else {
        $stmt = db()->prepare('INSERT INTO members(name,email,phone,plan,status,joined_on) VALUES(?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $name, $email, $phone, $plan, $status, $joined);
        $stmt->execute();
        flash('Member added.');
    }
    redirect('members.php');
}

$plans = db()->query('SELECT title FROM plans ORDER BY price')->fetch_all(MYSQLI_ASSOC);
$members = db()->query('SELECT * FROM members ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/_header.php';
?>
<h1 class="h3 mb-3">Members</h1>
<section class="admin-panel mb-4">
  <h2 class="h5 mb-3"><?= $edit ? 'Edit Member' : 'Add Member' ?></h2>
  <form method="post" class="row g-3">
    <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
    <div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
    <div class="col-md-4"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= e($edit['email'] ?? '') ?>" required></div>
    <div class="col-md-4"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
    <div class="col-md-4">
      <label class="form-label">Plan</label>
      <select class="form-select" name="plan" required>
        <?php foreach ($plans as $plan): ?>
          <option <?= (($edit['plan'] ?? '') === $plan['title']) ? 'selected' : '' ?>><?= e($plan['title']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select class="form-select" name="status">
        <?php foreach (['Active', 'Pending', 'Expired'] as $status): ?>
          <option <?= (($edit['status'] ?? 'Active') === $status) ? 'selected' : '' ?>><?= e($status) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4"><label class="form-label">Joined On</label><input class="form-control" type="date" name="joined_on" value="<?= e($edit['joined_on'] ?? date('Y-m-d')) ?>"></div>
    <div class="col-12"><button class="btn btn-warning"><?= $edit ? 'Update Member' : 'Add Member' ?></button></div>
  </form>
</section>
<section class="admin-panel">
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Plan</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($members as $member): ?>
        <tr>
          <td><?= e($member['name']) ?></td><td><?= e($member['email']) ?></td><td><?= e($member['phone']) ?></td>
          <td><?= e($member['plan']) ?></td><td><?= e($member['status']) ?></td>
          <td><a class="btn btn-sm btn-outline-light" href="?edit=<?= e($member['id']) ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" href="?delete=<?= e($member['id']) ?>" onclick="return confirm('Delete this member?')">Delete</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
