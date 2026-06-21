<?php
require_once __DIR__ . '/includes/config.php';

$errors = [];
$old = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'interest' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'interest' => trim($_POST['interest'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
    ];

    if ($old['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) {
        $errors['name'] = 'Name must be between 2 and 100 characters.';
    }

    if ($old['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($old['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^[0-9+\-\s]{7,20}$/', $old['phone'])) {
        $errors['phone'] = 'Enter a valid phone number.';
    }

    if ($old['interest'] === '') {
        $errors['interest'] = 'Enquiry type is required.';
    } elseif (mb_strlen($old['interest']) < 2 || mb_strlen($old['interest']) > 120) {
        $errors['interest'] = 'Enquiry type must be between 2 and 120 characters.';
    }

    if ($old['message'] === '') {
        $errors['message'] = 'Message is required.';
    } elseif (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 1000) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO enquiries(name,email,phone,message,status) VALUES(?,?,?,?,?)');
            $status = 'New';
            $fullMessage = 'Enquiry Type: ' . $old['interest'] . "\n\n" . $old['message'];
            $stmt->bind_param('sssss', $old['name'], $old['email'], $old['phone'], $fullMessage, $status);
            $stmt->execute();
            flash('Thank you. Our team will contact you soon.');
            redirect('index.php#contact');
        } catch (Throwable $exception) {
            $errors['form'] = 'Unable to send enquiry right now. Please try again.';
        }
    }
}

$contactFlash = flash();
$plans = db()->query('SELECT * FROM plans ORDER BY price')->fetch_all(MYSQLI_ASSOC);
$trainers = db()->query('SELECT * FROM trainers ORDER BY id')->fetch_all(MYSQLI_ASSOC);
$programs = db()->query('SELECT * FROM programs ORDER BY id')->fetch_all(MYSQLI_ASSOC);
$testimonials = db()->query('SELECT * FROM testimonials ORDER BY id')->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en" ng-app="gymApp">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zym Fitness - Gym & Training Center</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>
<body ng-controller="gymCtrl">
<nav class="navbar navbar-expand-lg navbar-dark site-nav fixed-top">
  <div class="container">
    <a class="brand-mark" href="#"><span>ZYM</span><small>FITNESS</small></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#plans">Plans</a></li>
        <li class="nav-item"><a class="nav-link" href="#trainers">Trainers</a></li>
        <li class="nav-item"><a class="nav-link" href="#members">Members</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item"><a class="join-link ms-lg-3" href="#contact">Join Now <i class="bi bi-chevron-right"></i></a></li>
        <li class="nav-item"><a class="nav-link" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="hero">
  <div class="container hero-content">
    <p class="eyebrow">ZYM FITNESS</p>
    <h1><span>Transform</span> Yourself</h1>
    <h2>Stronger Body. Stronger Mind. Better You.</h2>
    <p>Join ZYM Fitness and start your journey towards a healthier, stronger and confident you.</p>
    <div class="hero-actions">
      <a class="btn-primary-fit" href="#contact">Join Now <i class="bi bi-chevron-right"></i></a>
      <a class="btn-outline-fit" href="#programs">Explore Programs</a>
    </div>
  </div>
</header>

<main>
  <section class="container feature-wrap">
    <div class="feature-strip">
      <div class="feature"><i class="bi bi-lightning-charge-fill"></i><strong>Modern Equipment</strong><span>Train with the latest machines.</span></div>
      <div class="feature"><i class="bi bi-person-arms-up"></i><strong>Expert Trainers</strong><span>Certified trainers at every step.</span></div>
      <div class="feature"><i class="bi bi-clipboard2-pulse-fill"></i><strong>Personalized Plans</strong><span>Workout and diet plans for goals.</span></div>
      <div class="feature"><i class="bi bi-heart-pulse-fill"></i><strong>Healthy Lifestyle</strong><span>Build better fitness habits.</span></div>
    </div>
  </section>

  <section class="container about-section" id="about">
    <div class="about-photo">
      <img src="assets/images/training-collage.png" alt="Gym training">
    </div>
    <div class="about-copy">
      <p class="eyebrow">About Us</p>
      <h2>Welcome To <span>Zym Fitness</span></h2>
      <p>At ZYM Fitness, we believe fitness is not just about building muscles. It is about building a better version of yourself with the right environment, expert guidance and motivation.</p>
      <a class="btn-outline-fit" href="#contact">Read More</a>
    </div>
  </section>

  <section id="programs" class="program-section">
    <div class="container">
      <div class="section-heading">
        <p class="eyebrow">Our Programs</p>
        <h2>Choose Your Goal</h2>
      </div>
      <div class="program-grid">
        <?php foreach ($programs as $program): ?>
        <article class="program-card">
          <img src="<?= e($program['image']) ?>" alt="<?= e($program['title']) ?>">
          <div class="program-card-body">
            <i class="bi <?= e($program['icon']) ?>"></i>
            <h3><?= e($program['title']) ?></h3>
            <p><?= e($program['description']) ?></p>
            <a href="#contact">Learn More <i class="bi bi-arrow-right"></i></a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="plans" class="container py-5">
    <div class="section-heading">
      <h2>Membership Plans</h2>
      <p>Choose a plan that fits your training goal.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($plans as $plan): ?>
      <div class="col-md-4">
        <article class="price-card">
          <h3><?= e($plan['title']) ?></h3>
          <div class="price">Rs <?= e(number_format((float) $plan['price'], 0)) ?></div>
          <p><?= e($plan['duration']) ?></p>
          <span><?= e($plan['features']) ?></span>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="trainers" class="section-band py-5">
    <div class="container">
      <div class="section-heading">
        <h2>Expert Trainers</h2>
        <p>Focused coaching for weight loss, strength and endurance.</p>
      </div>
      <div class="row g-4">
        <?php foreach ($trainers as $trainer): ?>
        <div class="col-md-4">
          <article class="trainer-card">
            <img src="<?= e($trainer['image']) ?>" alt="<?= e($trainer['name']) ?>">
            <div>
              <h3><?= e($trainer['name']) ?></h3>
              <p><?= e($trainer['speciality']) ?></p>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="section-heading">
      <h2>Gallery</h2>
      <p>Training spaces included in the project image folder.</p>
    </div>
    <div class="gallery-grid">
      <img src="assets/images/gym-floor.svg" alt="Gym floor">
      <img src="assets/images/cardio-zone.svg" alt="Cardio zone">
      <img src="assets/images/strength-zone.svg" alt="Strength zone">
      <img src="assets/images/group-class.svg" alt="Group class">
    </div>
  </section>

  <section id="members" class="section-band py-5">
    <div class="container">
      <div class="section-heading">
        <h2>Active Members</h2>
        <p>Live member data loaded through AngularJS API.</p>
      </div>
      <div class="table-responsive">
        <table class="table table-dark table-striped align-middle public-table">
          <thead><tr><th>Name</th><th>Plan</th><th>Status</th></tr></thead>
          <tbody>
            <tr ng-repeat="m in members">
              <td>{{m.name}}</td>
              <td>{{m.plan}}</td>
              <td>{{m.status}}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="container py-5">
    <div class="section-heading">
      <p class="eyebrow">What Our Members Say</p>
      <h2>Success Stories</h2>
    </div>
    <div class="testimonial-grid">
      <?php foreach ($testimonials as $item): ?>
      <article class="testimonial-card">
        <div class="quote">"</div>
        <p><?= e($item['message']) ?></p>
        <strong><?= e($item['name']) ?></strong>
        <span><?= e($item['rating']) ?></span>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="cta-band">
    <div class="container cta-inner">
      <i class="bi bi-calendar2-check"></i>
      <div>
        <h2>Ready To Transform Your Life?</h2>
        <p>Join ZYM Fitness today and start your fitness journey.</p>
      </div>
      <a class="btn-dark-fit" href="#contact">Join Now <i class="bi bi-chevron-right"></i></a>
    </div>
  </section>

  <section id="contact" class="container py-5">
    <div class="row g-4 align-items-start">
      <div class="col-lg-5">
        <div class="section-heading text-start">
          <h2>Join Zym Fitness</h2>
          <p>Submit your details and manage the enquiry from the admin panel.</p>
        </div>
        <p class="contact-line">Phone: +91 98765 43210</p>
        <p class="contact-line">Email: info@zymfitness.local</p>
      </div>
      <div class="col-lg-7">
        <?php if ($contactFlash): ?><div class="alert alert-<?= e($contactFlash['type']) ?>"><?= e($contactFlash['message']) ?></div><?php endif; ?>
        <?php if (isset($errors['form'])): ?><div class="alert alert-danger"><?= e($errors['form']) ?></div><?php endif; ?>
        <form class="contact-form" method="post" action="index.php#contact" novalidate>
          <div class="row g-3">
            <div class="col-md-6">
              <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" placeholder="Name" value="<?= e($old['name']) ?>" required>
              <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" name="email" type="email" placeholder="Email" value="<?= e($old['email']) ?>" required>
              <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" name="phone" placeholder="Phone" value="<?= e($old['phone']) ?>" required>
              <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
              <input class="form-control enquiry-input <?= isset($errors['interest']) ? 'is-invalid' : '' ?>" name="interest" placeholder="Membership enquiry / plan name" value="<?= e($old['interest']) ?>" required>
              <?php if (isset($errors['interest'])): ?><div class="invalid-feedback"><?= e($errors['interest']) ?></div><?php endif; ?>
            </div>
            <div class="col-12">
              <textarea class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" name="message" rows="4" placeholder="Your message" required><?= e($old['message']) ?></textarea>
              <?php if (isset($errors['message'])): ?><div class="invalid-feedback"><?= e($errors['message']) ?></div><?php endif; ?>
            </div>
            <div class="col-12"><button type="submit" class="btn btn-warning fw-semibold">Send Enquiry</button></div>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <a class="brand-mark" href="#"><span>ZYM</span><small>FITNESS</small></a>
      <p>Stronger Body. Stronger Mind. Better You.</p>
    </div>
    <div>
      <h3>Quick Links</h3>
      <a href="#about">About Us</a>
      <a href="#programs">Programs</a>
      <a href="#plans">Pricing</a>
      <a href="#contact">Contact</a>
    </div>
    <div>
      <h3>Contact Us</h3>
      <p>+91 98765 43210</p>
      <p>info@zymfitness.local</p>
      <p>New Delhi, India</p>
    </div>
    <div>
      <h3>Admin</h3>
      <p>Username: admin</p>
      <p>Password: admin123</p>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="frontend/app.js"></script>
</body>
</html>
