<?php require_once 'db.php'; ?>
<div class="navbar">
  <div class="brand">SafeLogin Portal</div>
  <nav class="nav">
    <a class="<?php echo active('index.php'); ?>" href="index.php">Home</a>
    <a class="<?php echo active('buy-emails.php'); ?>" href="buy-emails.php">Buy Emails</a>
    <a class="<?php echo active('support.php'); ?>" href="support.php">Support</a>
    <?php if(is_logged_in()): ?>
      <a class="<?php echo active('update-profile.php'); ?>" href="update-profile.php">Profile</a>
      <a href="logout.php" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
    <?php else: ?>
      <a class="<?php echo active('login.php'); ?>" href="login.php">Login</a>
      <a class="<?php echo active('register.php'); ?>" href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</div>
