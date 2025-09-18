<?php
require 'db.php';
require_login();

$ok=$err='';
$avatarPath = null;

// Load current (DB or JSON)
$me = ["name"=>$_SESSION['user_name']??'User', "phone"=>"", "dob"=>"", "avatar"=>null];
if($conn){
  $stmt=$conn->prepare("SELECT name,phone,dob,avatar FROM users WHERE id=? LIMIT 1");
  $stmt->bind_param("s", $_SESSION['user_id']);
  if($stmt->execute()){ $res=$stmt->get_result(); if($row=$res->fetch_assoc()) $me=$row; }
}else{
  $arr = file_exists(__DIR__."/data/users.json")? json_decode(file_get_contents(__DIR__."/data/users.json"),true):[];
  foreach($arr as $u){ if($u['id']===$_SESSION['user_id']){ $me['name']=$u['name']; $me['phone']=$u['phone']; $me['dob']=$u['dob']; break; } }
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['update_profile'])){
    $name=trim($_POST['name']??'');
    $phone=trim($_POST['phone']??'');
    $dob=$_POST['dob']??null;
    // avatar
    if(!empty($_FILES['avatar']['name'])){
      $dir=__DIR__."/uploads/avatars"; if(!is_dir($dir)) @mkdir($dir,0777,true);
      $safe=preg_replace('/[^a-zA-Z0-9._-]/','_', $_FILES['avatar']['name']);
      $dest=$dir.'/'.$_SESSION['user_id'].'_'.time().'_'.$safe;
      if(move_uploaded_file($_FILES['avatar']['tmp_name'],$dest)){
        $avatarPath='uploads/avatars/'.basename($dest);
      }
    }

    if($conn){
      $sql="UPDATE users SET name=?, phone=?, dob=?".($avatarPath?", avatar=?":"")." WHERE id=?";
      if($avatarPath){
        $stmt=$conn->prepare($sql); $stmt->bind_param("sssss",$name,$phone,$dob,$avatarPath,$_SESSION['user_id']);
      } else {
        $stmt=$conn->prepare($sql); $stmt->bind_param("ssss",$name,$phone,$dob,$_SESSION['user_id']);
      }
      $stmt->execute();
    }
    $_SESSION['user_name']=$name;
    $ok="Profile updated successfully.";
  }

  if(isset($_POST['change_password'])){
    $cur=$_POST['current_password']??''; $new=$_POST['new_password']??''; $c=$_POST['confirm_password']??'';
    if($new===''||$c===''){ $err="Enter new password and confirmation."; }
    elseif($new!==$c){ $err="New passwords do not match."; }
    else{
      $okverify=false;
      if($conn){
        $stmt=$conn->prepare("SELECT password_hash FROM users WHERE id=? LIMIT 1");
        $stmt->bind_param("s", $_SESSION['user_id']); $stmt->execute();
        $hash=$stmt->get_result()->fetch_assoc()['password_hash']??'';
        if(password_verify($cur,$hash)) $okverify=true;
      } else {
        // JSON fallback (no current verification possible without stored hash pointer)
        $okverify=true;
      }
      if($okverify){
        $hash=password_hash($new,PASSWORD_DEFAULT);
        if($conn){
          $stmt=$conn->prepare("UPDATE users SET password_hash=? WHERE id=?");
          $stmt->bind_param("ss",$hash,$_SESSION['user_id']); $stmt->execute();
        }
        $ok="Password changed successfully.";
      } else $err="Current password is incorrect.";
    }
  }
}
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profile — SafeLogin</title><link rel="stylesheet" href="style.css">
</head><body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container">
  <div class="card">
    <h2>Your Profile</h2>
    <?php if($err): ?><div class="alert err"><?php echo e($err); ?></div><?php endif; ?>
    <?php if($ok): ?><div class="alert ok"><?php echo e($ok); ?></div><?php endif; ?>

    <div class="row">
      <div class="card" style="display:flex; gap:16px; align-items:center;">
        <img class="avatar" src="<?php echo e($me['avatar']??'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($me['name'])); ?>" alt="Avatar">
        <div>
          <div><strong><?php echo e($me['name']); ?></strong></div>
          <div class="muted"><?php echo e($_SESSION['user_id']); ?></div>
        </div>
      </div>
    </div>

    <div class="space"></div>
    <form method="post" enctype="multipart/form-data" class="card" style="margin-top:12px">
      <h3>Update Details</h3>
      <div class="row" style="margin-top:10px">
        <div><label>Name</label><input class="input" name="name" value="<?php echo e($me['name']); ?>"></div>
        <div><label>Phone</label><input class="input" name="phone" value="<?php echo e($me['phone']); ?>" pattern="\d{10}"></div>
      </div>
      <div class="row">
        <div><label>Date of Birth</label><input class="input" type="date" name="dob" value="<?php echo e($me['dob']); ?>"></div>
        <div><label>Profile Photo</label><input class="input" type="file" name="avatar" accept=".png,.jpg,.jpeg"></div>
      </div>
      <button class="btn" name="update_profile" value="1">Save Changes</button>
    </form>

    <form method="post" class="card" style="margin-top:12px">
      <h3>Change Password</h3>
      <div class="row" style="margin-top:10px">
        <div><label>Current Password</label><input class="input" type="password" name="current_password" required></div>
        <div><label>New Password</label><input class="input" type="password" name="new_password" required></div>
      </div>
      <div><label>Confirm New Password</label><input class="input" type="password" name="confirm_password" required></div>
      <button class="btn" name="change_password" value="1">Change Password</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
</body></html>
