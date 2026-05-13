<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

include_once(__DIR__ . '/ai_client.php');
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
	pyae_ai_json_error('Please login first.', 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	pyae_ai_json_error('Invalid request.', 405);
}

$message = pyae_ai_request_value('message');
if ($message === '') {
	echo json_encode(array('success' => false, 'error' => 'Please type a message first.'));
	exit();
}

if (strlen($message) > 1200) {
	$message = substr($message, 0, 1200);
}

$system_prompt = 'You are Cryofrost AI, a helpful assistant inside a social media website. Reply clearly, warmly, and briefly. Use simple language. Keep most answers under 80 words unless the user asks for details.';
$error = '';
$error_code = 200;
$answer = pyae_ai_generate_text($system_prompt, $message, 220, 0.7, 'ai_chatbot.php', $error, $error_code);

if ($answer === '') {
	pyae_ai_json_error($error !== '' ? $error : 'No AI response was generated.', $error_code);
}

echo json_encode(array('success' => true, 'reply' => $answer));
?>
