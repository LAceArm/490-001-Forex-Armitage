<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../communication/mail.php';

function renderTemplate($template, $data) {
	ob_start();
	$file = __DIR__ . "/../communication/templates/$template.php";
	if (file_exists($file)) { include $file; }
	return ob_get_clean();
}

function SendEmail($userId, $subject, $template, $data) {
	$postman = getMail();

	global $conn;

	$stmt = $conn->prepare(
		"SELECT email, username FROM users WHERE user_id = ?"
	);
	$stmt->bind_param("i", $userId);
	$stmt->execute();
	$row = $stmt->get_result()->fetch_assoc();

	if (!$row) {
		return ["success" => false, "message" => "Email or username do not exist"];
	}
	
	/*if (!isset($request["emails"])) {
		return ["success" => false, "message" => "No emails sent"];
	}
	else if (gettype($request["emails"]) !== "array") {
		return ["success" => false, "message" => "Emails must be of type Array"];	
	}
	else if (empty($request["emails"])) {
		return ["success" => false, "message" => "Email Array must not be empty"];
	}*/

	$postman->addAddress($row["email"], $row["username"]);

	$postman->Subject = $subject;

	$postman->msgHTML(renderTemplate($template, $data));

	if ($postman->Send()) {
		return ["message" => "Email Sent Successfully", "success" => true];
	}
	else {
		return ["message" => "Email could not be sent", "success" => false];
	}
}
