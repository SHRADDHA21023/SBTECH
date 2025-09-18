<?php
require 'db.php';
 // make sure DB connection is available
$success = $error = '';

// ---- ADD THIS BLOCK ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = (int)($_POST['quantity'] ?? 1);
    $coupon = trim($_POST['coupon'] ?? '');
    
    // Determine plan and price
    if ($qty == 1) {
        $plan = 'Basic';
        $price_per_email = 150;
    } elseif ($qty == 10) {
        $plan = 'Pro';
        $price_per_email = 140;
    } else {
        $plan = 'Enterprise';
        $price_per_email = 130;
    }

    // Discount logic
    $discount = 0;
    if (strtolower($coupon) === 'save10') {
        $discount = 0.10; // 10%
    }

    $total = $qty * $price_per_email;
    $total_after_discount = $total - ($total * $discount);

    // Store in DB
    if ($conn) {
        $stmt = $conn->prepare("INSERT INTO orders (plan, quantity, price_per_email, coupon, discount, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sidssd", $plan, $qty, $price_per_email, $coupon, $discount, $total_after_discount);
        $stmt->execute();
        $stmt->close();
    }

    $success = "Order placed for {$qty} email(s). Total: ₹" . number_format($total_after_discount, 2);
}
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buy Emails — SafeLogin</title>
<link rel="stylesheet" href="style.css">
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: url('https://images.unsplash.com/photo-1521791136064-7986c2920216') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  .overlay {
    background: linear-gradient(to bottom right, rgba(0,0,0,0.6), rgba(37,117,252,0.6));
    flex: 1;
    padding: 40px;
  }
  .page-title {
    text-align: center;
    color: white;
    font-size: 2rem;
    margin-bottom: 30px;
  }
  .cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
  }
  .card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(14px);
    border-radius: 18px;
    padding: 20px;
    color: white;
    text-align: center;
    width: 300px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.35);
    transition: transform 0.3s ease;
  }
  .card:hover { transform: scale(1.05); }
  .price {
    font-size: 2rem;
    font-weight: bold;
    margin: 10px 0;
  }
  .form-group {
    margin-top: 20px;
    text-align: left;
  }
  label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
  }
  .input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.85);
  }
  .btn {
    margin-top: 15px;
    width: 100%;
    padding: 12px;
    background: #2575fc;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: transform 0.2s ease, background 0.3s ease;
  }
  .btn:hover { background: #1b5fd0; transform: scale(1.03); }
  .alert {
    margin-top: 15px;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
  }
  .alert.success { background: rgba(0,255,0,0.15); border-left: 4px solid green; color: #ccffcc; }
</style>
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="overlay">
  <h2 class="page-title">Buy Business Emails</h2>

  <?php if($success): ?><div class="alert success"><?php echo e($success); ?></div><?php endif; ?>

  <div class="cards">
    <div class="card">
      <h3>Basic Plan</h3>
      <p class="price">₹150/email</p>
      <form method="post">
        <div class="form-group">
          <label>Quantity</label>
          <input type="number" class="input" name="quantity" min="1" value="1" required>
        </div>
        <div class="form-group">
          <label>Coupon Code</label>
          <input type="text" class="input" name="coupon" placeholder="Enter coupon (optional)">
        </div>
        <button class="btn">Buy Now</button>
      </form>
    </div>

    <div class="card">
      <h3>Pro Plan</h3>
      <p class="price">₹140/email</p>
      <form method="post">
        <input type="hidden" name="quantity" value="10">
        <div class="form-group">
          <label>Coupon Code</label>
          <input type="text" class="input" name="coupon" placeholder="Enter coupon (optional)">
        </div>
        <button class="btn">Buy 10 Emails</button>
      </form>
    </div>

    <div class="card">
      <h3>Enterprise Plan</h3>
      <p class="price">₹130/email</p>
      <form method="post">
        <input type="hidden" name="quantity" value="50">
        <div class="form-group">
          <label>Coupon Code</label>
          <input type="text" class="input" name="coupon" placeholder="Enter coupon (optional)">
        </div>
        <button class="btn">Buy 50 Emails</button>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
