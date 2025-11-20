<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Messaging App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light p-0">
  <div class="d-flex flex-column vh-100">
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
      <span class="navbar-brand mb-0 h1">Messaging App</span>
      <div class="d-flex align-items-center">
        <?php if (is_logged_in()): $me = current_user(); ?>
          <img src="uploads/avatars/<?php echo htmlspecialchars($me['avatar']?:'default.png'); ?>" class="avatar me-2"> 
          <span class="me-3"><?php echo htmlspecialchars($me['name']); ?></span>
          <a href="?page=users" class="btn btn-sm btn-outline-primary me-2">Messages</a>
          <a href="?page=profile" class="btn btn-sm btn-outline-secondary me-2">Profile</a>
          <a href="?page=logout" class="btn btn-sm btn-outline-danger">Logout</a>
        <?php else: ?>
          <a href="?page=login" class="btn btn-sm btn-primary me-2">Login</a>
          <a href="?page=register" class="btn btn-sm btn-outline-primary">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>
  <div class="container flex-grow-1 scroll-area">
   
