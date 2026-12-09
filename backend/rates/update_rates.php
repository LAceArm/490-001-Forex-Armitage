<?php
require_once __DIR__ . '/rates.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../clients/dmz_client.php';
require_once __DIR__ . '/../clients/log_publisher.php';
require_once __DIR__ . "/../communication/rate_alert.php";

// Bother the DMZ for current rates
$reply = sendToDmz(["type" => "get_current_rates"]);

if (!$reply["success"]) {
	publishLog("Rate update failed, DMZ error: " . $reply["error"], "rates_error");
	exit(1);
}

// All rates in one reply share a date, so the first entry's date stands in for the batch
$rateDate = $reply["rates"][0]["date"];

// If history has no rows for this date yet, this is the first update for it
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM rate_history WHERE rate_date = ?");
$stmt->bind_param("s", $rateDate);
$stmt->execute();
$firstUpdate = $stmt->get_result()->fetch_assoc()["count"] == 0;

$updated = 0;

foreach ($reply["rates"] as $row) {
	$currencyCode = $row["quote"];
	$rate = $row["rate"];
	$rateDate = $row["date"];

	// Retrieve currency id and rate
	$currency = getCurrencyIdAndRate($currencyCode);
	if (!$currency) {
		publishLog("Rate update skipped unknown currency: $currencyCode", "rates_error");
		continue;
	}
	$currencyId = $currency["currency_id"];

	// Overwrite the latest rate
	$stmt = $conn->prepare("UPDATE currencies SET units_per_usd = ? WHERE currency_id = ?");
	$stmt->bind_param("di", $rate, $currencyId);
	$stmt->execute();

	// Save today's history row, replacing it if the script already ran today
	$stmt = $conn->prepare("DELETE FROM rate_history WHERE currency_id = ? AND rate_date = ?");
	$stmt->bind_param("is", $currencyId, $rateDate);
	$stmt->execute();

	// Insert values into rate_history table
	$stmt = $conn->prepare("INSERT INTO rate_history (units_per_usd, currency_id, rate_date) VALUES (?, ?, ?)");
	$stmt->bind_param("dis", $rate, $currencyId, $rateDate);
	$stmt->execute();
	
	$updated++;
}

publishLog("Rates updated: $updated currencies", "rates_update");

// Digest goes out only on the first update for a given rate date
if ($firstUpdate) {
	$users = $conn->query("SELECT user_id FROM alerts");
	foreach ($users as $user) {
		sendRateAlert($user["user_id"]);
	}
}