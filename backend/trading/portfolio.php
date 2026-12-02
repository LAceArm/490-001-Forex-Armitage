<?php
function getPortfolio($userId)
{
    global $conn;

    $stmt = $conn->prepare("SELECT starting_cash FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $portfolio = $stmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare(
        "SELECT c.currency_code, p.amount, p.amount / c.units_per_usd AS usd_value
        FROM positions p
        JOIN currencies c ON c.currency_id = p.currency_id
        WHERE p.user_id = ?"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $holdings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $amounts = [];
    foreach ($holdings as $row) {
        $amounts[$row["currency_code"]] = (float)$row["amount"];
    }

    return [
        "success"       => true,
        "starting_cash" => $portfolio["starting_cash"],
        "holdings"      => $holdings,
        "amounts"       => $amounts
    ];
}
