<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'Name, email and password are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email.';
    }
    if ($password !== $password2) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $db = getDB();
        
        // Check if email already exists
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = 'Email is already registered.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $avatarName = null;
        
        if (!empty($_FILES['avatar']['name'])) {
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $errors[] = 'Avatar must be an image.';
            } else {
                $avatarName = uniqid('av_') . '.' . $ext;
                if (!is_dir('uploads/avatars')) mkdir('uploads/avatars', 0755, true);
                move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/avatars/' . $avatarName);
            }
        }
        
        if (empty($errors)) {
            $stmt = $db->prepare('INSERT INTO users (name,email,phone,password_hash,avatar) VALUES (?,?,?,?,?)');
            $stmt->bind_param('sssss', $name, $email, $phone, $hash, $avatarName);
            if ($stmt->execute()) {
                $_SESSION['registration_success'] = 'Registration successful! You can now login.';
                header('Location: index.php?page=login');
                exit;
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}

include 'header.php';
?>

<div class="row justify-content-center py-5 px-3">
    <div class="col-md-6 card p-4 shadow-sm">

      <h3 class="mb-4 text-center">Register</h3>
      <?php if ($errors): ?>
          <div class="alert alert-danger"><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Name *</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Confirm Password *</label>
          <input type="password" name="password2" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Avatar (optional)</label>
          <input type="file" name="avatar" class="form-control" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
        <a href="?page=login" class="btn btn-link">Already have an account?</a>
      </form>

    </div>
</div>

<?php include 'footer.php'; ?>
