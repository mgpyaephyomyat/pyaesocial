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

$draft = pyae_ai_request_value('draft');
if ($draft === '') {
	echo json_encode(array('success' => false, 'error' => 'Write a draft first.'));
	exit();
}

$system_prompt = 'Rewrite the draft as one short social media caption. Keep it under 18 words, natural, creative, and add 1 or 2 fitting emojis. Return only the caption.';
$error = '';
$error_code = 200;
$caption = pyae_ai_generate_text($system_prompt, $draft, 45, 0.8, 'ai_caption.php', $error, $error_code);

if ($caption === '') {
	pyae_ai_json_error($error !== '' ? $error : 'No caption was generated.', $error_code);
}

echo json_encode(array('success' => true, 'caption' => $caption));
?>
