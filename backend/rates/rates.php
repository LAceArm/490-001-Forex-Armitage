<?php
// Returns the currency's id and its rate (units per 1 USD), or null if not found
function getCurrencyIdAndRate($currencyCode)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT currency_id, units_per_usd
        FROM currencies 
        WHERE currency_code = ?"
    );
    $stmt->bind_param("s", $currencyCode);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return null;
    }

    return ["currency_id" => (int)$row["currency_id"], "units_per_usd" => (float)$row["units_per_usd"]];
}

// Returns the full list of rates
function getRates()
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT currency_code, units_per_usd
        FROM currencies
        WHERE currency_code <> 'USD'
        ORDER BY currency_code"
    );
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    if (!$rows) {
        return ["success" => false, "message" => "No rates found"];
    }

    return ["success" => true, "rates" => $rows];
}

// Latest rate per currency id (units per 1 USD)
function getLatestRates($currencyId)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT units_per_usd
        FROM currencies
        WHERE currency_id = ?"
    );
    $stmt->bind_param("i", $currencyId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ["success" => false, "message" => "No rate found"];
    }

    return ["success" => true, "rate" => (float)$row["units_per_usd"]];
}

// Rate (units per 1 USD) for one currency from $daysBack days ago
function getPreviousRates($currencyId, $daysBack)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT units_per_usd
        FROM rate_history
        WHERE currency_id = ? AND rate_date <= CURDATE() - INTERVAL ? DAY
        ORDER BY rate_date DESC
        LIMIT 1"
    );
    $stmt->bind_param("ii", $currencyId, $daysBack);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        return ["success" => false, "message" => "No rate found"];
    }

    return ["success" => true, "rate" => (float)$row["units_per_usd"]];
}
