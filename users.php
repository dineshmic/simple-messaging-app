<?php
$db = getDB();
$me = $_SESSION['user_id'];

// Fetch all other users with last message preview and unseen count
$users = [];
$res = $db->query('SELECT id,name,email,avatar FROM users WHERE id != ' . intval($me) . ' ORDER BY name');

while ($u = $res->fetch_assoc()) {
    $uid = $u['id'];
    
    // Last message
    $stmt = $db->prepare('SELECT message_text, created_at FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY created_at DESC LIMIT 1');
    $stmt->bind_param('iiii', $me, $uid, $uid, $me);
    $stmt->execute();
    $lm = $stmt->get_result()->fetch_assoc();
    $u['last_message'] = $lm ? $lm['message_text'] : '';
    $u['last_time'] = $lm ? $lm['created_at'] : null;
    
    // Unseen count
    $stmt2 = $db->prepare('SELECT COUNT(*) as cnt FROM messages WHERE sender_id=? AND receiver_id=? AND is_seen=0');
    $stmt2->bind_param('ii', $uid, $me);
    $stmt2->execute();
    $cnt = $stmt2->get_result()->fetch_assoc();
    $u['unseen'] = intval($cnt['cnt']);
    
    $users[] = $u;
}

include 'header.php';
?>
<div class="auto-overflow">
  <div class="card p-3 p-md-4 shadow-sm">
    <h3 class="mb-4">Messages</h3>
    <div class="users-list">
      <?php if (empty($users)): ?>
        <p class="text-muted">No other users found. Register more users to start messaging!</p>
      <?php else: ?>
        <?php foreach ($users as $u): ?>
          <a href="?page=chat&user_id=<?php echo $u['id']; ?>" class="user-row">
            <img src="uploads/avatars/<?php echo htmlspecialchars($u['avatar']?:'default.png'); ?>" class="avatar me-3">
            <div class="flex-grow-1">
              <div><strong><?php echo htmlspecialchars($u['name']); ?></strong></div>
              <div class="text-muted small">
                <?php 
                  if ($u['last_message']) {
                    echo htmlspecialchars(strlen($u['last_message'])>60 ? substr($u['last_message'],0,57).'...' : $u['last_message']);
                  } else {
                    echo 'No messages yet';
                  }
                ?>
              </div>
            </div>
            <div class="text-end">
              <?php if ($u['unseen']>0): ?>
                <span class="badge bg-danger"><?php echo $u['unseen']; ?></span>
              <?php endif; ?>
              <div class="text-muted small mt-1"><?php echo $u['last_time'] ? date('M d, H:i', strtotime($u['last_time'])) : ''; ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>
