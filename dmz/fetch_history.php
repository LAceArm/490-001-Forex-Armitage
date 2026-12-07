<?php
require_once __DIR__ . '/logging/log_publisher.php';
function getRateHistory()
{
    $symbols = [
        "USD/JPY",
        "USD/GBP",
        "USD/EUR",
        "USD/CNY",
        "USD/CHF",
        "USD/AED"
    ];

    $endDate = date("Y-m-d");
    $startDate = date("Y-m-d", strtotime("-1 year"));

    $history = [];
    $errors = [];

    foreach ($symbols as $symbol) {

        [$baseCode, $quoteCode] = explode("/", $symbol);

        $url = "https://api.frankfurter.dev/v2/rates"
             . "?base=" . strtolower($baseCode)
             . "&quotes=" . strtolower($quoteCode)
             . "&from=" . $startDate
             . "&to=" . $endDate;

        $response = @file_get_contents($url);

        if ($response === false) {
            $errors[] = "Failed to fetch history for $symbol";

	    error_log("Failed to fetch history for $symbol");
 	    publishLog("Failed to fetch history for $symbol", "api_error");

            continue;
        }

        $data = json_decode($response, true);

        if (!is_array($data)) {
            $errors[] = "Invalid history response for $symbol";

	   error_log("Invalid history response for $symbol");
 	   publishLog("Invalid history response for $symbol", "api_error");

            continue;
        }

        foreach ($data as $row) {

            if (!isset($row["date"]) || !isset($row["rate"])) {
                continue;
            }

            $history[] = [
                "base" => $baseCode,
                "quote" => $quoteCode,
                "rate" => $row["rate"],
                "date" => $row["date"]
            ];
        }
    }

    if (empty($history)) {
	error_log("Unable to retrieve rate history");
	publishLog("Unable to retrieve rate histroy", "api_error");


        return [
            "success" => false,
            "error" => "Unable to retrieve rate history",
            "details" => $errors
        ];
    }

    return [
        "success" => true,
        "history" => $history,
        "errors" => $errors
    ];
}
?>
