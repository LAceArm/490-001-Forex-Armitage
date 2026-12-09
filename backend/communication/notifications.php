<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../trading/history.php';

// Enable trade alerts
function saveTradeAlert($userId, $tradeEnabled)
{
    global $conn;

    try {
        $stmt = $conn->prepare(
            "INSERT INTO alerts (user_id, trade_enabled) 
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE trade_enabled = VALUES(trade_enabled)"
        );
        $stmt->bind_param("ii", $userId, $tradeEnabled);
        $stmt->execute();
    } catch (Throwable $e) {
        publishLog($e->getMessage(), 'database_error');
        return ["success" => false, "error" => "Query attempt failed"];
    }

    return [
        "success" => true,
        "trade_enabled" => $tradeEnabled
    ]; 
}

// Enable rate alerts
function saveRateAlert($userId, $rateEnabled)
{
    global $conn;

    try {
        $stmt = $conn->prepare(
            "INSERT INTO alerts (user_id, rate_enabled) 
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE rate_enabled = VALUES(rate_enabled)"
        );
        $stmt->bind_param("ii", $userId, $rateEnabled);
        $stmt->execute();
    } catch (Throwable $e) {
        publishLog($e->getMessage(), 'database_error');
        return ["success" => false, "error" => "Query attempt failed"];
    }

    return [
        "success" => true,
        "rate_enabled" => $rateEnabled
    ]; 
}