<?php
require_once __DIR__ . '/../clients/log_publisher.php';

function loginUser($username, $password)
{
	global $conn;

	publishLog("Login attempt from user " . $username, "login_attempt");

	$stmt = $conn->prepare(
		"SELECT user_id, password_hash
		FROM users
		WHERE username = ?"
	);
	$stmt->bind_param("s", $username);
	$stmt->execute();
	$user = $stmt->get_result()->fetch_assoc();

	if (!$user) {
		publishLog("Login attempt from user " . $username . " unsuccessful", "user_not_found");
		return ["success" => false];
	}
	
	if (!password_verify($password, $user["password_hash"])) {
		publishLog("Login attempt from user " . $username . " unsuccessful", "password_mismatch");
		return ["success" => false];
	}

	publishLog("Login attempt from user " . $username . " successful", "login_attempt");

	return ["success" => true, "user_id" => $user["user_id"]];
}
