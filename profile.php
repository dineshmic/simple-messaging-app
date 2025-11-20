<?php
$db = getDB();
$uid = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if ($name === '' || $email === '') {
        $msg = 'Name and email required.';
    } else {
        $avatarName = null;
        
        if (!empty($_FILES['avatar']['name'])) {
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $msg = 'Avatar must be an image.';
            } else {
                $avatarName = uniqid('av_') . '.' . $ext;
                if (!is_dir('uploads/avatars')) mkdir('uploads/avatars', 0755, true);
                move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/avatars/' . $avatarName);
            }
        }
        
        if ($msg === '') {
            if ($avatarName) {
                $stmt = $db->prepare('UPDATE users SET name=?,email=?,phone=?,avatar=? WHERE id=?');
                $stmt->bind_param('ssssi', $name, $email, $phone, $avatarName, $uid);
            } else {
                $stmt = $db->prepare('UPDATE users SET name=?,email=?,phone=? WHERE id=?');
                $stmt->bind_param('sssi', $name, $email, $phone, $uid);
            }
            if ($stmt->execute()) {
                $msg = 'Profile updated successfully!';
            } else {
                $msg = 'DB error.';
            }
        }
    }
}

$stmt = $db->prepare('SELECT id,name,email,phone,avatar FROM users WHERE id = ?');
$stmt->bind_param('i', $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include 'header.php';
?>
<div class="auto-overflow">
  <div class="row justify-content-center py-lg-5 p-3">
    <div class="col-md-6 card p-4 shadow-sm">
      <h3 class="mb-4">Your Profile</h3>
      <?php if ($msg): ?>
          <div class="alert <?php echo strpos($msg, 'success') !== false ? 'alert-success' : 'alert-danger'; ?>">
              <?php echo htmlspecialchars($msg); ?>
          </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Avatar</label>
          <?php if ($user['avatar']): ?>
            <div class="my-3">
              <img src="uploads/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" class="rounded-circle" style="width:100px;height:100px;object-fit:cover;">
            </div>
          <?php endif; ?>
          <input type="file" name="avatar" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
      </form>
    </div>
  </div>  
</div>
<?php include 'footer.php'; ?>
