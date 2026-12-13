<p>Hello <?= htmlspecialchars($data["username"]) ?>,</p>

<p>Daily rates for your held currencies.</p>

<p>Rates (USD per 1 unit)</p>
<?php foreach ($data["rates"] as $r): ?>
    <p>Currency: <?= htmlspecialchars($r["code"]) ?></p>
    <p>Today's rate: <?= number_format($r["today"], 6) ?></p>
    <p>Yesterday's rate: <?= $r["yesterday"] !== null ? number_format($r["yesterday"], 6) : "-" ?></p>
    <p>Change from yesterday: <?= $r["yesterday_change"] !== null ? sprintf("%+.2f%%", $r["yesterday_change"]) : "-" ?></p>
    <p>Last week's rate: <?= $r["week"] !== null ? number_format($r["week"], 6) : "-" ?></p>
    <p>Change from last week: <?= $r["week_change"] !== null ? sprintf("%+.2f%%", $r["week_change"]) : "-" ?></p>
<?php endforeach; ?>

<p>Hearts and kisses,
    <br>Forex Armitage</p>