<?php
require 'db.php';
$err = $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  $cpass = $_POST['confirm_password'] ?? '';
  $phone = trim($_POST['phone'] ?? '');
  $dob = $_POST['dob'] ?? null;

  if ($name === '' || $email === '' || $pass === '' || $cpass === '') {
    $err = "All required fields must be filled.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = "Invalid email address.";
  } elseif (!preg_match('/^\d{10}$/', $phone)) {
    $err = "Phone must be 10 digits.";
  } elseif ($pass !== $cpass) {
    $err = "Passwords do not match.";
  } else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    if ($conn) {
      $stmt = $conn->prepare("INSERT INTO users(name,email,password_hash,phone,dob,created_at) VALUES(?,?,?,?,?,NOW())");
      if ($stmt) {
        $stmt->bind_param("sssss", $name, $email, $hash, $phone, $dob);
        if ($stmt->execute()) { $ok = "Registration successful. You can login now."; }
        else { $err = "Email already registered or DB error."; }
      } else { $err = "Database not ready."; }
    } else {
      json_store(__DIR__."/data/users.json", [
        "id"=>uniqid("u_"), "name"=>$name, "email"=>$email, "pass"=>$hash, "phone"=>$phone, "dob"=>$dob, "created_at"=>date('c')
      ]);
      $ok = "Registration successful (stored locally). You can login now.";
    }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register — SafeLogin</title>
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
  header {
    background: transparent;
    padding: 20px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 1000;
  }
  header .logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
  }
  header nav {
    display: flex;
    gap: 20px;
    align-items: center;
  }
  header nav a {
    color: white;
    text-decoration: none;
    font-weight: 600;
  }
  header nav a.login-btn {
    background: rgba(255,255,255,0.1);
    padding: 8px 18px;
    border-radius: 6px;
  }
  /* Card Styles */
  .overlay {
    background: linear-gradient(to bottom right, rgba(0,0,0,0.65));
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
  }
  .register-card {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(18px);
    border-radius: 20px;
    padding: 35px;
    color: white;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
    max-width: 600px;
    width: 100%;
    animation: fadeInUp 0.9s ease-out;
    border: 1px solid rgba(255,255,255,0.2);
    text-align: center;
  }
  .register-card img.logo-img {
    width: 100px;
    height: auto;
    margin-bottom: 15px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.5);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  }
  h2 {
    font-size: 2.2rem;
    margin-bottom: 10px;
    font-weight: 700;
  }
  p.muted {
    color: #d1d5db;
    margin-bottom: 20px;
  }
  .row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }
  .row > div { flex: 1; min-width: 48%; }
  label { font-weight: bold; display: block; margin-top: 10px; }
  .input-group { position: relative; }
  .input {
    width: 100%;
    padding: 12px;
    padding-right: 40px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.9);
    font-size: 15px;
    margin-top: 4px;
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
    padding: 14px;
    margin-top: 20px;
    background: linear-gradient(to right, #2575fc, #6a11cb);
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
  }
  .btn:hover { 
    transform: scale(1.04); 
    box-shadow: 0 6px 20px rgba(37,117,252,0.5); 
  }
  .alert.err {
    background: rgba(255,0,0,0.15);
    border-left: 4px solid red;
    padding: 10px;
    margin-bottom: 14px;
    border-radius: 6px;
    color: #ffcccc;
  }
  .alert.ok {
    background: rgba(0,255,0,0.15);
    border-left: 4px solid green;
    padding: 10px;
    margin-bottom: 14px;
    border-radius: 6px;
    color: #ccffcc;
  }
  .meter {
    height: 8px;
    background: #e5e7eb;
    border-radius: 999px;
    overflow: hidden;
    margin-top: 6px;
  }
  .meter > span {
    display: block;
    height: 100%;
    width: 0;
  }
  .meter.weak > span { width: 33%; background: #ef4444; }
  .meter.medium > span { width: 66%; background: #f59e0b; }
  .meter.strong > span { width: 100%; background: #10b981; }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<!-- Navigation bar -->
<header>
  <div class="logo">SafeLogin</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="buy-emails.php">Buy Emails</a>
    <a href="support.php">Support</a>
    <a href="register.php">Register</a>
    <a href="login.php" class="login-btn">Login</a>
  </nav>
</header>

<div class="overlay">
  <div class="register-card">
    <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" alt="User Icon" class="logo-img">
    <h2>Create your account</h2>
    <p class="muted">It’s quick — just a few details.</p>
    <?php if($err): ?><div class="alert err"><?php echo e($err); ?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert ok"><?php echo e($ok); ?></div><?php endif; ?>

    <form method="post" novalidate>
      <div class="row">
        <div><label>Full Name</label><input class="input" name="name" required value="<?php echo e($_POST['name']??''); ?>"></div>
        <div><label>Phone</label><input class="input" name="phone" required pattern="\d{10}" value="<?php echo e($_POST['phone']??''); ?>"></div>
      </div>
      <div class="row">
        <div><label>Email</label><input class="input" type="email" name="email" required value="<?php echo e($_POST['email']??''); ?>"></div>
        <div><label>Date of Birth</label><input class="input" type="date" name="dob" value="<?php echo e($_POST['dob']??''); ?>"></div>
      </div>
      <div>
        <label>Password</label>
        <div class="input-group">
          <input class="input" type="password" id="pass" name="password" required>
          <span class="eye-icon" id="eye1">👁</span>
        </div>
        <div class="meter" id="meter"><span></span></div>
        <small class="muted">Use 8+ chars with letters, numbers & symbols.</small>
      </div>
      <div>
        <label>Confirm Password</label>
        <div class="input-group">
          <input class="input" type="password" id="cpass" name="confirm_password" required>
          <span class="eye-icon" id="eye2">👁</span>
        </div>
      </div>
      <button class="btn">Create Account</button>
    </form>
    <p class="muted">Already have an account? <a href="login.php" style="color:#fff;font-weight:bold;">Login</a></p>
  </div>
</div>

<script>
const pass = document.getElementById('pass');
const meter = document.getElementById('meter');
function scorePwd(p){
  let s = 0;
  if(p.length>=8) s++;
  if(/[A-Z]/.test(p)&&/[a-z]/.test(p)) s++;
  if(/\d/.test(p)) s++;
  if(/[^A-Za-z0-9]/.test(p)) s++;
  return s;
}
pass.addEventListener('input', ()=>{
  const s = scorePwd(pass.value);
  meter.className = 'meter ' + (s<=1?'weak':(s<=2?'medium':'strong'));
});
document.getElementById('eye1').onclick=()=>{
  pass.type = pass.type==='password'?'text':'password';
  eye1.textContent = pass.type==='password'?'👁':'🙈';
};
const cpass = document.getElementById('cpass');
document.getElementById('eye2').onclick=()=>{
  cpass.type = cpass.type==='password'?'text':'password';
  eye2.textContent = cpass.type==='password'?'👁':'🙈';
};
</script>
</body>
</html>
