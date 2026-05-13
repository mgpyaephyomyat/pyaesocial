<?php
if (!function_exists('pyae_ai_load_config')) {
	function pyae_ai_load_config() {
		$config_path = __DIR__ . '/openai_config.php';
		if (is_file($config_path)) {
			include_once($config_path);
			return true;
		}
		return false;
	}
}

if (!function_exists('pyae_ai_json_error')) {
	function pyae_ai_json_error($message, $code) {
		http_response_code($code);
		echo json_encode(array('success' => false, 'error' => $message));
		exit();
	}
}

if (!function_exists('pyae_ai_setting')) {
	function pyae_ai_setting($name) {
		if (defined($name)) {
			$value = constant($name);
			if (trim((string)$value) !== '') {
				return trim((string)$value);
			}
		}

		$value = getenv($name);
		if ($value !== false && trim((string)$value) !== '') {
			return trim((string)$value);
		}

		if (isset($_SERVER[$name]) && trim((string)$_SERVER[$name]) !== '') {
			return trim((string)$_SERVER[$name]);
		}

		return '';
	}
}

if (!function_exists('pyae_ai_request_value')) {
	function pyae_ai_request_value($name) {
		$value = isset($_POST[$name]) ? trim((string)$_POST[$name]) : '';
		if ($value !== '') {
			return $value;
		}

		$raw_body = file_get_contents('php://input');
		$json_body = json_decode($raw_body, true);
		if (is_array($json_body) && isset($json_body[$name])) {
			return trim((string)$json_body[$name]);
		}

		return '';
	}
}

if (!function_exists('pyae_ai_post_json')) {
	function pyae_ai_post_json($url, $payload, $api_key, $timeout) {
		$json_payload = json_encode($payload);
		$headers = array(
			'Content-Type: application/json',
			'Authorization: Bearer ' . $api_key
		);
		$last_error = '';

		if (function_exists('curl_init')) {
			$ch = curl_init($url);
			curl_setopt_array($ch, array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST => true,
				CURLOPT_HTTPHEADER => $headers,
				CURLOPT_POSTFIELDS => $json_payload,
				CURLOPT_TIMEOUT => $timeout
			));
			if (defined('CURL_IPRESOLVE_V4')) {
				curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
			}

			$response = curl_exec($ch);
			$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			$error = curl_error($ch);
			curl_close($ch);

			if ($response !== false) {
				return array('response' => $response, 'status' => $status, 'error' => '');
			}

			$last_error = $error;
		}

		if (ini_get('allow_url_fopen')) {
			$context = stream_context_create(array(
				'http' => array(
					'method' => 'POST',
					'header' => implode("\r\n", $headers),
					'content' => $json_payload,
					'timeout' => $timeout,
					'ignore_errors' => true
				),
				'ssl' => array(
					'verify_peer' => true,
					'verify_peer_name' => true
				)
			));
			$response = @file_get_contents($url, false, $context);
			$status = 0;

			if (isset($http_response_header) && is_array($http_response_header)) {
				foreach ($http_response_header as $header_line) {
					if (preg_match('#^HTTP/\S+\s+(\d+)#', $header_line, $matches)) {
						$status = (int)$matches[1];
						break;
					}
				}
			}

			if ($response !== false) {
				return array('response' => $response, 'status' => $status, 'error' => '');
			}

			if ($last_error === '') {
				$last_error = 'Could not open the AI HTTPS connection.';
			}
		}

		if ($last_error === '') {
			$last_error = 'PHP cURL or allow_url_fopen must be enabled on this server.';
		}

		return array('response' => false, 'status' => 0, 'error' => $last_error);
	}
}

if (!function_exists('pyae_ai_text_from_chat')) {
	function pyae_ai_text_from_chat($data) {
		if (isset($data['choices'][0]['message']['content'])) {
			return trim($data['choices'][0]['message']['content']);
		}

		if (isset($data['choices']) && is_array($data['choices'])) {
			foreach ($data['choices'] as $choice) {
				if (isset($choice['message']['content'])) {
					return trim($choice['message']['content']);
				}
			}
		}

		return '';
	}
}

if (!function_exists('pyae_ai_text_from_responses')) {
	function pyae_ai_text_from_responses($data) {
		$text = '';
		if (isset($data['output_text'])) {
			return trim($data['output_text']);
		}

		if (isset($data['output']) && is_array($data['output'])) {
			foreach ($data['output'] as $item) {
				if (!isset($item['content']) || !is_array($item['content'])) {
					continue;
				}
				foreach ($item['content'] as $content) {
					if (isset($content['text'])) {
						$text .= $content['text'];
					}
				}
			}
		}

		return trim($text);
	}
}

if (!function_exists('pyae_ai_generate_text')) {
	function pyae_ai_generate_text($system_prompt, $user_text, $max_tokens, $temperature, $caller, &$error, &$error_code) {
		$config_loaded = pyae_ai_load_config();
		$provider = strtolower(pyae_ai_setting('AI_PROVIDER'));
		if ($provider === '') {
			$provider = 'groq';
		}

		$endpoint = '';
		$payload = array();
		$api_key = '';
		$service_name = '';

		if ($provider === 'openai') {
			$service_name = 'OpenAI';
			$api_key = pyae_ai_setting('OPENAI_API_KEY');
			if (!$api_key || $api_key === 'PASTE_YOUR_NEW_OPENAI_API_KEY_HERE') {
				$error = 'OpenAI API key is not configured. ' . ($config_loaded ? 'openai_config.php was found, but OPENAI_API_KEY is empty or still placeholder.' : 'openai_config.php was not found beside ' . $caller . '.');
				$error_code = 500;
				return '';
			}

			$model = pyae_ai_setting('OPENAI_MODEL');
			if ($model === '') {
				$model = 'gpt-4o-mini';
			}

			$endpoint = 'https://api.openai.com/v1/responses';
			$payload = array(
				'model' => $model,
				'input' => array(
					array(
						'role' => 'system',
						'content' => array(array('type' => 'input_text', 'text' => $system_prompt))
					),
					array(
						'role' => 'user',
						'content' => array(array('type' => 'input_text', 'text' => $user_text))
					)
				),
				'max_output_tokens' => $max_tokens
			);
		} else {
			$service_name = 'Groq';
			$api_key = pyae_ai_setting('GROQ_API_KEY');
			if (!$api_key || $api_key === 'PASTE_YOUR_GROQ_API_KEY_HERE') {
				$error = 'Groq API key is not configured. ' . ($config_loaded ? 'openai_config.php was found, but GROQ_API_KEY is empty or still placeholder.' : 'openai_config.php was not found beside ' . $caller . '.');
				$error_code = 500;
				return '';
			}

			$model = pyae_ai_setting('GROQ_MODEL');
			if ($model === '') {
				$model = 'llama-3.1-8b-instant';
			}

			$endpoint = 'https://api.groq.com/openai/v1/chat/completions';
			$payload = array(
				'model' => $model,
				'messages' => array(
					array('role' => 'system', 'content' => $system_prompt),
					array('role' => 'user', 'content' => $user_text)
				),
				'max_tokens' => $max_tokens,
				'temperature' => $temperature
			);
		}

		$request = pyae_ai_post_json($endpoint, $payload, $api_key, 35);
		if ($request['response'] === false) {
			$error = 'Could not connect to AI. Your host must allow outbound HTTPS requests.';
			$error_code = 500;
			return '';
		}

		$data = json_decode($request['response'], true);
		if ($request['status'] < 200 || $request['status'] >= 300) {
			$error = isset($data['error']['message']) ? $data['error']['message'] : $service_name . ' request failed.';
			$error_code = 500;
			return '';
		}

		$error = '';
		$error_code = 200;
		return ($provider === 'openai') ? pyae_ai_text_from_responses($data) : pyae_ai_text_from_chat($data);
	}
}
?>
