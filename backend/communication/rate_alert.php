<?php
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../processors/mail_processor.php';
require_once __DIR__ . '/../rates/rates.php';
require_once __DIR__ . '/../trading/portfolio.php';

function sendRateAlert($userId) 
{
    global $conn;
    
    // Functionality for emailing rate updates
    try {
        // Attaches user_id's rate_enabled value to $stmt --> $alert
        $stmt = $conn->prepare("SELECT rate_enabled FROM alerts WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $alert = $stmt->get_result()->fetch_assoc();

        // Checks if $alert value is true (1) or false (0)
        if ($alert['rate_enabled'] != 1) {
            return;
        }

        $holdings = getPortfolio($userId)["holdings"];
        $rates = [];

        foreach ($holdings as $row) {
            $code = $row["currency_code"];

            if ($code === 'USD') {
                continue;
            }

            $currencyId = getCurrencyIdAndRate($code)["currency_id"];

            $today         = getLatestRate($currencyId);
            $yesterdayRate = getPreviousRate($currencyId, 1);
            $weekRate      = getPreviousRate($currencyId, 7);

            $rates[] = [
                "code"             => $code,
                "today"            => 1 / $today,
                "yesterday"        => 1 / $yesterdayRate,
                "yesterday_change" => ($yesterdayRate / $today - 1) * 100,
                "week"             => 1 / $weekRate,
                "week_change"      => ($weekRate / $today - 1) * 100
            ];
        }

        $now = (new DateTime("now", new DateTimeZone("America/New_York")))->format("M j");
        $subject = "Daily rates, " . $now;

        $data = [
            "rates" => $rates,
            "time"  => $now
        ];

        // Send email with subject, template, and data
        sendEmail($userId, $subject, "rate_email", $data);
    } catch (Throwable $e) {
        publishLog('Rate alert email failed: ' . $e->getMessage(), 'email_error');
    }
}