<?php require 'db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home — SafeLogin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('https://images.unsplash.com/photo-1508780709619-79562169bc64?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navigation Bar */
    nav {
      background: rgba(0, 0, 0, 0.65);
      backdrop-filter: blur(10px);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 999;
    }
    nav h1 {
      color: white;
      font-size: 1.6rem;
      margin: 0;
      font-weight: bold;
    }
    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      padding: 8px 14px;
      border-radius: 6px;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    nav ul li a:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: scale(1.05);
    }

    /* Overlay and Home Card */
    .overlay {
      background: rgba(0, 0, 0, 0.6);
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px;
    }
    .home-card {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(14px);
      border-radius: 16px;
      padding: 40px;
      text-align: center;
      color: white;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      max-width: 500px;
      width: 100%;
      animation: fadeInUp 0.8s ease-out;
    }
    h2 {
      font-size: 2rem;
      margin-bottom: 12px;
    }
    p.muted {
      color: #d1d5db;
      font-size: 1rem;
    }
    .btn, .btn.secondary, .btn.ghost {
      padding: 12px 18px;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: transform 0.2s ease, background 0.3s ease;
    }
    .btn {
      background:black;
      border: 1px solid rgba(255, 255, 255, 0.5);
      color: white;
    }
    .btn:hover { background: #1b5fd0; transform: scale(1.05); }
    .btn.secondary {
      background:black;
      border: 1px solid rgba(255, 255, 255, 0.5);
      color: white;
    }
    .btn.secondary:hover { background: #1b5fd0; }
    .btn.ghost {
       background:black;
      border: 1px solid rgba(255, 255, 255, 0.5);
      color: white;
    }
    .btn.ghost:hover { background: #1b5fd0; }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Custom Navbar -->
  <nav>
    <h1>SafeLogin Portal</h1>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="buy-emails.php">Buy Emails</a></li>
      <li><a href="support.php">Support</a></li>
      <?php if(!is_logged_in()): ?>
        <li><a href="register.php">Register</a></li>
        <li><a href="login.php">Login</a></li>
      <?php else: ?>
        <li><a href="profile.php">Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php endif; ?>
    </ul>
  </nav>
  
  <div class="overlay">
    <div class="home-card">
      <h2>Welcome<?php echo is_logged_in() ? ", ".e($_SESSION['user_name'] ?? "User") : ""; ?></h2>
      <p class="muted">👋WELCOME TO SBTECH👋</p>
      <div style="display:flex; gap:10px; justify-content:center; margin-top:20px; flex-wrap: wrap;">
        <a class="btn" href="buy-emails.php">Buy Emails</a>
        <a class="btn secondary" href="support.php">Support</a>
        <?php if(!is_logged_in()): ?>
          <a class="btn ghost" href="register.php">Create Account</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
