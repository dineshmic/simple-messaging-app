<?php
require_once 'config.php';
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    echo json_encode(['success'=>false,'error'=>'Unauthorized']);
    exit;
}

$db = getDB();
$me = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

if ($action === 'fetch') {
    $other = intval($_GET['user_id'] ?? 0);
    if (!$other) {
        echo json_encode(['success'=>false]);
        exit;
    }
    
    // Mark messages to me from other as seen
    $stmt = $db->prepare('UPDATE messages SET is_seen=1 WHERE sender_id=? AND receiver_id=?');
    $stmt->bind_param('ii', $other, $me);
    $stmt->execute();

    // Fetch all messages between me and other
    $stmt2 = $db->prepare('SELECT m.*, u.name as sender_name, u.avatar as sender_avatar FROM messages m JOIN users u ON u.id = m.sender_id WHERE (m.sender_id=? AND m.receiver_id=?) OR (m.sender_id=? AND m.receiver_id=?) ORDER BY m.created_at ASC');
    $stmt2->bind_param('iiii', $me, $other, $other, $me);
    $stmt2->execute();
    $res = $stmt2->get_result();
    
    $html = '';
    while ($m = $res->fetch_assoc()) {
        $isMe = ($m['sender_id'] == $me);
        $cls = $isMe ? 'me' : 'them';
        $html .= '<div class="message '. $cls .'">';
        $html .= '<div class="bubble">';
        if ($m['message_text']) {
            $html .= '<div>'.nl2br(htmlspecialchars($m['message_text'])).'</div>';
        }
        if ($m['message_image']) {
            $html .= '<div><img src="uploads/messages/'.htmlspecialchars($m['message_image']).'" class="img-fluid rounded mt-2" style="max-width:200px;max-height:200px;"></div>';
        }
        $html .= '<div class="small text-muted">' . date('M d, H:i', strtotime($m['created_at']));
        if ($isMe) {
            $html .= $m['is_seen'] ? ' • Seen' : '';
        }
        $html .= '</div>';
        $html .= '</div></div>';
    }
    
    echo json_encode(['success'=>true,'html'=>$html]);
    exit;
}

if ($action === 'send') {
    $to = intval($_POST['to_user'] ?? 0);
    $text = trim($_POST['message_text'] ?? '');
    $imageName = null;
    
    if (!empty($_FILES['message_image']['name'])) {
        $ext = pathinfo($_FILES['message_image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array(strtolower($ext), $allowed)) {
            echo json_encode(['success'=>false,'error'=>'Invalid image']);
            exit;
        }
        $imageName = uniqid('m_') . '.' . $ext;
        if (!is_dir('uploads/messages')) mkdir('uploads/messages', 0755, true);
        move_uploaded_file($_FILES['message_image']['tmp_name'], 'uploads/messages/' . $imageName);
    }
    
    if (!$to) {
        echo json_encode(['success'=>false,'error'=>'Invalid recipient']);
        exit;
    }
    if ($text === '' && !$imageName) {
        echo json_encode(['success'=>false,'error'=>'Message empty']);
        exit;
    }
    
    $stmt = $db->prepare('INSERT INTO messages (sender_id,receiver_id,message_text,message_image) VALUES (?,?,?,?)');
    $stmt->bind_param('iiss', $me, $to, $text, $imageName);
    
    if ($stmt->execute()) {
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false,'error'=>'DB error']);
    }
    exit;
}

echo json_encode(['success'=>false,'error'=>'Unknown action']);
