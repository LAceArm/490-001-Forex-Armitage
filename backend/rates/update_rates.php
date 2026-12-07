<?php
require_once __DIR__ . '/rates.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../clients/dmz_client.php';
require_once __DIR__ . '/../clients/log_publisher.php';

$reply = sendToDmz(["type" => "get_current_rates"]);

if (!$reply["success"]) {
	publishLog("Rate update failed, DMZ error: " . $reply["error"], "rates_error");
	exit(1);
}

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
