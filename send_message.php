<?php
include('db.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(array('success' => false, 'error' => 'Login required'));
    exit();
}

$user_id = (int) $_SESSION['id'];
$friend_id = isset($_POST['friend_id']) ? (int) $_POST['friend_id'] : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($friend_id <= 0 || $friend_id === $user_id) {
    echo json_encode(array('success' => false, 'error' => 'Invalid friend'));
    exit();
}

if ($message === '') {
    echo json_encode(array('success' => false, 'error' => 'Message is empty'));
    exit();
}

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS chat_messages (
        id INT NOT NULL AUTO_INCREMENT,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX chat_pair_idx (sender_id, receiver_id, id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$access_sql = mysqli_query($conn, "
    SELECT sender.id AS sender_id, receiver.id AS receiver_id
    FROM users sender
    INNER JOIN users receiver ON receiver.id='$friend_id'
    WHERE sender.id='$user_id'
    AND (sender.status IS NULL OR sender.status!='banned')
    AND (receiver.status IS NULL OR receiver.status!='banned')
    LIMIT 1
");

if (!$access_sql || mysqli_num_rows($access_sql) == 0) {
    echo json_encode(array('success' => false, 'error' => 'Chat is not available'));
    exit();
}

$safe_message = mysqli_real_escape_string($conn, $message);
$insert_sql = mysqli_query($conn, "
    INSERT INTO chat_messages (sender_id, receiver_id, message, created_at)
    VALUES ('$user_id', '$friend_id', '$safe_message', NOW())
");

if (!$insert_sql) {
    echo json_encode(array('success' => false, 'error' => 'Message was not sent'));
    exit();
}

echo json_encode(array(
    'success' => true,
    'message' => array(
        'id' => mysqli_insert_id($conn),
        'sender_id' => $user_id,
        'receiver_id' => $friend_id,
        'message' => $message,
        'created_at' => date('Y-m-d H:i'),
        'isMine' => true
    )
));
?>
