<?php
require 'db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $ok = false; $user = null;

  if ($conn) {
    $stmt = $conn->prepare("SELECT id,name,email,password_hash FROM users WHERE email=? LIMIT 1");
    if ($stmt) {
      $stmt->bind_param("s",$email); 
      $stmt->execute();
      $res = $stmt->get_result(); 
      $user = $res->fetch_assoc();
      if ($user && password_verify($pass, $user['password_hash'])) $ok = true;
    }
  } else {
    $arr = file_exists(__DIR__."/data/users.json")? json_decode(file_get_contents(__DIR__."/data/users.json"),true):[];
    foreach($arr as $u){ 
      if($u['email']===$email && password_verify($pass,$u['pass'])) { 
        $ok=true; 
        $user=['id'=>$u['id'],'name'=>$u['name']]; 
        break; 
      } 
    }
  }

  if ($ok) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    header("Location: " . (!empty($_GET['next'])? $_GET['next'] : "index.php"));
    exit;
  } else {
    $err = "Invalid email or password.";
  }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — SafeLogin</title>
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

  /* Navbar */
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

  /* Overlay and Login Card */
  .overlay {
    background: linear-gradient(to bottom right, rgba(0,0,0,0.65));
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
  }
  .login-card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(14px);
    border-radius: 18px;
    padding: 40px 35px;
    color: white;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.35);
    max-width: 420px;
    width: 100%;
    animation: fadeInUp 0.8s ease-out;
  }
  h2 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 20px;
    letter-spacing: 1px;
  }
  label {
    font-weight: bold;
    margin-top: 14px;
    display: block;
  }
  .input-group {
    position: relative;
  }
  .input {
    width: 100%;
    padding: 12px;
    padding-right: 40px;
    margin-top: 6px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.85);
    font-size: 15px;
  }
  .eye-icon {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 18px;
    color: #555;
    user-select: none;
  }
  .btn {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #2575fc;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: transform 0.2s ease, background 0.3s ease;
  }
  .btn:hover { background: #00102aff; transform: scale(1.03); }
  .alert.err {
    background: rgba(255,0,0,0.15);
    border-left: 4px solid red;
    padding: 10px;
    margin-bottom: 14px;
    border-radius: 6px;
    color: #ffcccc;
  }
  p.muted {
    text-align: center;
    margin-top: 18px;
    color: #e5e7eb;
  }
  p.muted a { color: #fff; text-decoration: underline; }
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
      <li><a href="login.php" style="background:rgba(255,255,255,0.15)">Login</a></li>
    <?php else: ?>
      <li><a href="profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php endif; ?>
  </ul>
</nav>

<div class="overlay">
  <div class="login-card">
    <h2>Welcome Back</h2>
    <?php if($err): ?><div class="alert err"><?php echo e($err); ?></div><?php endif; ?>
    <form method="post" novalidate>
      <label>Email</label>
      <input class="input" type="email" name="email" placeholder="Enter your email" required>

      <label>Password</label>
      <div class="input-group">
        <input class="input" type="password" id="pwd" name="password" placeholder="Enter your password" required>
        <span class="eye-icon" id="toggleEye">👁</span>
      </div>

      <button class="btn">Login</button>
    </form>
    <p class="muted">No account? <a href="register.php">Register</a></p>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>

<script>
const pwd = document.getElementById('pwd');
const eye = document.getElementById('toggleEye');
eye.addEventListener('click', () => {
  const type = pwd.type === 'password' ? 'text' : 'password';
  pwd.type = type;
  eye.textContent = type === 'password' ? '👁' : '🙈';
});
</script>
</body>
</html>
