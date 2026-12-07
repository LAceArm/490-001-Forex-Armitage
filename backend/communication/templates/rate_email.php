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

<!--
Subject: Your daily rates, Dec 2

Hi jdk39,

RATES (USD per 1 unit)
              Today     Yesterday    Change     7 days ago    Change
  CAD        0.7346       0.7358     -0.17%        0.7457     -1.48%
  EUR        1.0615       1.0601     +0.13%        1.0513     +0.97%
  JPY      0.006377     0.006394     -0.27%      0.006454     -1.19%

YOUR HOLDINGS (value in USD)
              You hold       Today    Yesterday    7 days ago
  USD       9,926.54     $9,926.54    $9,926.54    $9,926.54
  CAD         100.00        $73.46       $73.58       $74.57
  EUR         250.00       $265.38      $265.03      $262.83
  JPY      20,000.00       $127.54      $127.88      $129.08
  -----------------------------------------------------------
  Total                  $10,392.92   $10,393.03   $10,393.02
  Change vs today                         -0.00%       -0.00%

Forex Armitage
-->
