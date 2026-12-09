<?php
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . '/../communication/trade_alert.php';

function executeTrade($userId, $fromCode, $toCode, $fromAmount)
{
    global $conn;

    $fromCode   = strtoupper(trim($fromCode));
    $toCode     = strtoupper(trim($toCode));
    $fromAmount = (float)$fromAmount;

    // Makes sure number isn't negative or zero
    if ($fromAmount <= 0) {
        return ["success" => false, "error" => "Invalid amount"];
    }

    // Makes sure it doesn't make a useless trade like trading USD to USD
    if ($fromCode == $toCode) {
        return ["success" => false, "error" => "Choose different currencies"];
    }

    $fromCurrency = getCurrencyIdAndRate($fromCode);
    $toCurrency   = getCurrencyIdAndRate($toCode);

    // Stops the trade if currency doesn't exist or has no rate
    if (!$fromCurrency || !$toCurrency) {
        return ["success" => false, "error" => "Currency not found"];
    }

    $toAmount = $fromAmount / $fromCurrency["units_per_usd"] * $toCurrency["units_per_usd"];
    $tradeRate = $toAmount / $fromAmount;

    try {
        $holdingsBefore = getPortfolio($userId)["amounts"];

        $conn->begin_transaction();

        if (!sellCurrency($userId, $fromCurrency["currency_id"], $fromAmount)) {
            $conn->rollback();
            return ["success" => false, "error" => "Insufficient balance"];
        }

        buyCurrency($userId, $toCurrency["currency_id"], $toAmount);

        saveTrade(
            $userId,
            $fromCurrency["currency_id"],
            $toCurrency["currency_id"],
            $fromAmount,
            $toAmount,
            $tradeRate
        );

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        publishLog('Trade failed: ' . $e->getMessage(), 'trade_error');
        return ["success" => false, "error" => "Trade failed"];
    }

    sendTradeAlert($userId, $fromCode, $toCode, $fromAmount, $toAmount, $tradeRate, $holdingsBefore);

    return [
        "success"     => true,
        "from_code"   => $fromCode,
        "to_code"     => $toCode,
        "from_amount" => $fromAmount,
        "to_amount"   => $toAmount,
        "trade_rate"  => $tradeRate
    ];
}
