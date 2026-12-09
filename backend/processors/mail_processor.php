<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../communication/mail.php';

function renderTemplate($template, $data) {
	$file = __DIR__ . "/../communication/templates/$template.php";
	
	if (!file_exists($file)) { 
		publishLog("Email template not found: $template", 'email_error');
		return false; 
	}
	
	ob_start();
	include $file;
	return ob_get_clean();
}

function sendEmail($userId, $subject, $template, $data) {
	$postman = getMail();

	global $conn;

	$stmt = $conn->prepare("SELECT email, username FROM users WHERE user_id = ?");
	$stmt->bind_param("i", $userId);
	$stmt->execute();
	$row = $stmt->get_result()->fetch_assoc();

	if (!$row) {
		return ["success" => false, "message" => "Email or username do not exist"];
	}

	// Username
	$data["username"] = $row["username"];

	// Address
	$postman->addAddress($row["email"], $row["username"]);
	
	// Subject
	$postman->Subject = $subject;

	// Content
	$html = renderTemplate($template, $data);
	if ($html === false) {
		return ["success" => false, "message" => "Template not found"];
	}
	$postman->msgHTML($html);

	// Attempt send
	if ($postman->Send()) {
		return ["message" => "Email Sent: Success", "success" => true];
	}
	else {
		publishLog('Email send failed: ' . $postman->ErrorInfo, 'email_error');
		return ["message" => "Email Sent: Failed", "success" => false];
	}
}
