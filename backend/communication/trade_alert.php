<?php
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../processors/mail_processor.php';
require_once __DIR__ . '/../trading/portfolio.php';

function sendTradeAlert($userId, $fromCode, $toCode, $fromAmount, $toAmount, $tradeRate, $holdingsBefore)
{
    global $conn;
    
    // Functionality for emailing trade confirmation
    try {
        // Attaches user_id's trade_enabled value to $stmt --> $alert
        $stmt = $conn->prepare("SELECT trade_enabled FROM alerts WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $alert = $stmt->get_result()->fetch_assoc();

        // Checks if $alert value is true (1) or false (0)
        if (!$alert || $alert['trade_enabled'] != 1) {
            return;
        }

        $subject = "Trade completed: " . 
            number_format($fromAmount, 2) . " " . $fromCode 
            . " to " . 
            number_format($toAmount, 2) . " " . $toCode;

        $data = [
            "from_code"   => $fromCode,
            "to_code"     => $toCode,
            "from_amount" => $fromAmount,
            "to_amount"   => $toAmount,
            "trade_rate"  => $tradeRate,
            "before"      => $holdingsBefore,
            "after"       => getPortfolio($userId)["amounts"],
            "time"        => (new DateTime("now", new DateTimeZone("America/New_York")))->format("M j, Y, g:i A T")
            
        ];

        // Send email with subject, template, and data
        sendEmail($userId, $subject, "trade_email", $data);
    } catch (Throwable $e) {
        publishLog('Trade alert email failed: ' . $e->getMessage(), 'email_error');
    }
}