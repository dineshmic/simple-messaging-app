<?php
$db = getDB();
$me = $_SESSION['user_id'];
$other = intval($_GET['user_id'] ?? 0);

if ($other <= 0) {
    header('Location: index.php?page=users');
    exit;
}

$stmt = $db->prepare('SELECT id,name,avatar FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $other);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    header('Location: index.php?page=users');
    exit;
}

include 'header.php';
?>
<div class="h-100 mh-100 d-flex flex-column">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Chat with <?php echo htmlspecialchars($user['name']); ?></h3>
      <a href="?page=users" class="btn btn-sm btn-outline-secondary">← Back</a>
    </div>

    <div class="flex-grow-1 mb-3 auto-overflow chat-box">
        <div id="chat-box" class=""></div>
    </div>
    
  

  <form id="send-form" enctype="multipart/form-data" class="py-4">
    <input type="hidden" name="to_user" value="<?php echo $other; ?>">
    <input type="hidden" id="chat-user-id" value="<?php echo $other; ?>">
    
    <div class="mb-3">
      <textarea id="message-text" name="message_text" rows="3" class="form-control" placeholder="Type a message..."></textarea>
    </div>
    
    <div class="d-flex gap-2 align-items-center">
      <input type="file" name="message_image" class="form-control" accept="image/*">
      <button type="submit" class="btn btn-primary">Send</button>
    </div>
  </form>

</div>

<?php include 'footer.php'; ?>
