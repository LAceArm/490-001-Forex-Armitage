<?php
require_once __DIR__ . '/../clients/log_publisher.php';

function registerUser($username, $email, $password)
{
	global $conn;

	publishLog("Register attempt from " . $username, "register_attempt");

	// Hash password for security
	$passwordHash = password_hash($password, PASSWORD_DEFAULT);

	// Add new user to users table
	$stmt = $conn->prepare(
		"INSERT INTO users
		(username, email, password_hash)
		VALUES (?, ?, ?)"
	);
	$stmt->bind_param("sss", $username, $email, $passwordHash);

	// Basic error catching (i.e., duplicate username or email); prevents listener crash
	try {
		$stmt->execute();
	} catch (Exception $e) {
		publishLog("Registration attempt from " . $username . " unsuccessful", "register_attempt");
		return ["success" => false];
	}

	$userId = $conn->insert_id; // ID of new user

	// Copies starting cash into USD holdings
	$stmt = $conn->prepare(
		"INSERT INTO positions (user_id, currency_id, amount)
		SELECT u.user_id, c.currency_id, u.starting_cash
		FROM users u
		JOIN currencies c ON c.currency_code = 'USD'
		WHERE u.user_id = ?"
	);
	$stmt->bind_param("i", $userId);
	$stmt->execute();

	// User successfully registered
	publishLog("Registration attempt from " . $username . " successful", "register_attempt");

	return ["success" => true];
}
