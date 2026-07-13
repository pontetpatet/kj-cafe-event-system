<?php
// /includes/header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KJ Café</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Custom coffee-shop theme -->
  <link rel="stylesheet" href="/kj-cafe/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <a class="navbar-brand" href="/kj-cafe/index.php">
    <img src="/kj-cafe/images/logo1.png" alt="KJ Café Logo" style="height: 36px; margin-right: 10px;">
    Coffee &amp; Events
  </a>

  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
    <?php if(isset($_SESSION['user_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="/kj-cafe/dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/kj-cafe/auth/logout.php">Logout</a></li>
    <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="/kj-cafe/auth/login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="/kj-cafe/auth/register.php">Register</a></li>
    <?php endif; ?>
    </ul>
  </div>
</nav>

<?php if (isset($_SESSION['flash'])): ?>
  <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type']); ?> text-center mb-0">
    <?php echo htmlspecialchars($_SESSION['flash']['message']); ?>
  </div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
