<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$memberCount = db()->query('SELECT COUNT(*) AS total FROM members')->fetch_assoc()['total'];
$planCount = db()->query('SELECT COUNT(*) AS total FROM plans')->fetch_assoc()['total'];
$enquiryCount = db()->query("SELECT COUNT(*) AS total FROM enquiries WHERE status = 'New'")->fetch_assoc()['total'];
$latestMembers = db()->query('SELECT name, email, plan, joined_on FROM members ORDER BY id DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
require __DIR__ . '/_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard</h1>
    <p class="text-secondary mb-0">Manage members, plans and customer enquiries.</p>
  </div>
  <a class="btn btn-warning" href="../index.php">View Website</a>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="metric"><span>Members</span><strong><?= e($memberCount) ?></strong></div></div>
  <div class="col-md-4"><div class="metric"><span>Plans</span><strong><?= e($planCount) ?></strong></div></div>
  <div class="col-md-4"><div class="metric"><span>New Enquiries</span><strong><?= e($enquiryCount) ?></strong></div></div>
</div>
<section class="admin-panel">
  <h2 class="h5 mb-3">Latest Members</h2>
  <div class="table-responsive">
    <table class="table table-dark table-striped align-middle">
      <thead><tr><th>Name</th><th>Email</th><th>Plan</th><th>Joined</th></tr></thead>
      <tbody>
      <?php foreach ($latestMembers as $member): ?>
        <tr>
          <td><?= e($member['name']) ?></td>
          <td><?= e($member['email']) ?></td>
          <td><?= e($member['plan']) ?></td>
          <td><?= e($member['joined_on']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
