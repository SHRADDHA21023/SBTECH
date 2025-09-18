<?php
session_start();
require 'db.php';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $message  = trim($_POST['message'] ?? '');
    $fileName = '';

    // Handle file upload
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === 0) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '_' . basename($_FILES['attachment']['name']);
        move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $fileName);
    }

    // Validate required fields
    if ($subject && $category && $message) {
        if ($conn) {
            $stmt = $conn->prepare("
                INSERT INTO tickets(user_id, subject, category, message, attachment, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");

            $uid = $_SESSION['user_id'] ?? null;
            $stmt->bind_param("issss", $uid, $subject, $category, $message, $fileName);

            if ($stmt->execute()) {
                $success = "✅ Your support ticket has been submitted successfully.";
            } else {
                $error = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "❌ Database connection failed.";
        }
    } else {
        $error = "❌ All required fields must be filled.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Support — SafeLogin</title>
<link rel="stylesheet" href="style.css">
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: url('https://images.unsplash.com/photo-1525182008055-f88b95ff7980') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  .overlay {
    background: linear-gradient(to bottom right, rgba(0,0,0,0.6), rgba(37,117,252,0.6));
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
  }
  .support-card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(14px);
    border-radius: 18px;
    padding: 30px;
    color: white;
    box-shadow: 0 10px 35px rgba(0,0,0,0.35);
    max-width: 600px;
    width: 100%;
    animation: fadeInUp 0.8s ease-out;
  }
  h2 { text-align: center; margin-bottom: 10px; }
  p.muted { text-align: center; color: #d1d5db; margin-bottom: 20px; }
  label { display: block; font-weight: bold; margin-top: 10px; }
  .input, textarea, select {
    width: 100%;
    padding: 10px;
    margin-top: 4px;
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.85);
    font-size: 15px;
  }
  textarea { resize: vertical; min-height: 80px; }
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
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
  }
  .alert.success { background: rgba(0,255,0,0.15); border-left: 4px solid green; color: #ccffcc; }
  .alert.error { background: rgba(255,0,0,0.15); border-left: 4px solid red; color: #ffcccc; }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="overlay">
  <div class="support-card">
    <h2>Contact Support</h2>
    <p class="muted">Fill out the form below and we'll get back to you soon.</p>

    <?php if($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label>Subject</label>
      <input class="input" type="text" name="subject" required>

      <label>Category</label>
      <select class="input" name="category" required>
        <option value="">Select category</option>
        <option value="Technical Issue">Technical Issue</option>
        <option value="Billing">Billing</option>
        <option value="General Inquiry">General Inquiry</option>
      </select>

      <label>Message</label>
      <textarea name="message" required></textarea>

      <label>Attachment (optional)</label>
      <input class="input" type="file" name="attachment">

      <button class="btn">Submit Ticket</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
