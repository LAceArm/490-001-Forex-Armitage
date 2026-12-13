<?php
function createSession($userId)
{
	global $conn;

	$sessionKey = bin2hex(random_bytes(32));

	$stmt = $conn->prepare(
		"INSERT INTO sessions (session_key, user_id, exp)
		VALUES (?, ?, NOW() + INTERVAL 1 HOUR)"
	);
	$stmt->bind_param("si", $sessionKey, $userId);
	$stmt->execute();

	return $sessionKey;
}

function validateSession($sessionKey)
{
	global $conn;

	$stmt = $conn->prepare(
		"SELECT u.user_id, u.username
		FROM sessions s
		JOIN users u ON u.user_id = s.user_id
		WHERE s.session_key = ?
		AND s.exp > NOW()"
	);
	$stmt->bind_param("s", $sessionKey);
	$stmt->execute();
	$row = $stmt->get_result()->fetch_assoc();

	if (!$row) {
		return ["success" => false];
	}

	return ["success" => true] + $row;
}

function destroySession($sessionKey)
{
	global $conn;

	$stmt = $conn->prepare(
		"DELETE FROM sessions WHERE session_key = ?"
	);
	$stmt->bind_param("s", $sessionKey);
	$stmt->execute();

	return ["success" => true];
}
