<?php
require_once __DIR__ . '/../communication/mail.php';

function SendEmail($request) {
	$postman = getMail();

	if (!isset($request["emails"])) {
		return ["success" => false, "message" => "No emails sent"];
	}
	else if (gettype($request["emails"]) !== "array") {
		return ["success" => false, "message" => "Emails must be of type Array"];	
	}
	else if (empty($request["emails"])) {
		return ["success" => false, "message" => "Email Array must not be empty"];
	}

	// Note: the following loop assumes an associative array Where the Email is the key and the Username is the value
	$mailingList = $request["emails"];

	foreach($mailingList as $email => $username) {
		$postman->addAddress($email, $username);
	}

	$postman->Subject = "Important Update Regarding your investments";

	$postman->msgHTML(file_get_contents(__DIR__ . '/../communication/email.html'));

	if ($postman->Send()) {
		return ["message" => "Email Sent Successfully", "success" => true];
	}
	else {
		return ["message" => "Email could not be sent", "success" => false];
	}
}
