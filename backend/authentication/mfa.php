<?php
require_once __DIR__ . '/../authentication/session.php';
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../processors/mail_processor.php';

function generateMFA($userId) {
    global $conn;

    $otp = (string) random_int(100000, 999999);

    $stmt = $conn->prepare(
        "INSERT INTO mfa (user_id, otp, exp)
        VALUES (?, ?, NOW() + INTERVAL 5 MINUTE)
        ON DUPLICATE KEY UPDATE otp = VALUES(otp), exp = VALUES(exp)"
    );
    $stmt->bind_param("is", $userId, $otp);
    $saved = $stmt->execute();

    if (!$saved) {
        publishLog("Failed to generate OTP", "mfa_error");
        return ["success" => false, "message" => "Failed to generate OTP"];
    }

    $subject = "Your OTP code";
    $data = ["otp" => $otp];

    sendEmail($userId, $subject, "mfa_email", $data);
    return ["success" => true, "message" => "OTP generated succesfully"];
}

function verifyMFA($userId, $otp) {
    global $conn;

    $stmt = $conn->prepare(
        "SELECT otp
        FROM mfa
        WHERE user_id = ? AND exp > NOW()"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        publishLog("OTP code does not exist", "mfa_error");
        return ["success" => false, "message" => "OTP code does not exist"];
    }

    if ($row['otp'] == $otp) {
        $stmt = $conn->prepare("DELETE FROM mfa WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return [
            "success" => true,
            "user_id" => $userId,
            "session_key" => createSession($userId)
        ];
    } else {
        return ["success" => false, "message" => "OTP code does not match"];
    }
}