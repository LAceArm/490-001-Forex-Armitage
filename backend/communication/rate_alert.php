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
        if (!$alert || $alert['rate_enabled'] != 1) {
            return;
        }

        $holdings = getPortfolio($userId)["holdings"];
        $rates = [];

        foreach ($holdings as $row) {
            $code = $row["currency_code"];

            if ($code === 'USD') {
                continue;
            }

            $currency   = getCurrencyIdAndRate($code);
            $currencyId = $currency["currency_id"];

            $today      = $currency["units_per_usd"];
            $yesterday  = getPreviousRates($currencyId, 1);
            $week       = getPreviousRates($currencyId, 7);
            
            $yesterdayRate = $yesterday["success"] ? $yesterday["rate"] : null;
            $weekRate      = $week["success"] ? $week["rate"] : null;

            $rates[] = [
                "code"             => $code,
                "today"            => 1 / $today,
                "yesterday"        => $yesterdayRate ? 1 / $yesterdayRate : null,
                "yesterday_change" => $yesterdayRate ? ($yesterdayRate / $today - 1) * 100 : null,
                "week"             => $weekRate ? 1 / $weekRate : null,
                "week_change"      => $weekRate ? ($weekRate / $today - 1) * 100 : null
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