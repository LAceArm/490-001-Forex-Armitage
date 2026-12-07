<p>Hi <?= htmlspecialchars($data["username"]) ?>,</p>

<p>Your trade was successful.</p>

<!--You have: [from_amount] [from_code]-->
<p>You gave: <?= number_format($data["from_amount"], 2) ?> <?= $data["from_code"] ?></p>
<!--You received: [to_amount] [to_code]-->
<p>You received: <?= number_format($data["to_amount"], 2) ?> <?= $data["to_code"] ?></p>
<!--Rate 1 [from_code] = [trade_rate] [to-code]-->
<p>Rate: 1 <?= $data["from_code"] ?> = <?= number_format($data["trade_rate"], 4) ?> <?= $data["to_code"] ?></p>
<!--Time: M j, Y, g:i A T-->
<p>Time: <?= $data["time"] ?></p>

<p>Your holdings</p>
<table>
    <tr><th>Currency</th><th>Before</th><th>After</th></tr>
    <?php foreach ([$data["from_code"], $data["to_code"]] as $code): ?>
        <tr>
            <td><?= $code ?></td>
            <td><?= number_format($data["before"][$code], 2) ?></td>
            <td><?= number_format($data["after"][$code], 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p>Hearts and kisses,
    <br>Forex Armitage</p>

<!--Example

Hi jdk39,

Your trade was successful.

You gave: 10.00 USD

You received: 14.11 CAD

Rate: 1 USD = 1.4105 CAD

Time: Dec 2, 2026, 5:59 PM EST

Your holdings

Currency	Before	After
USD	99,638.21	99,628.21
CAD	510.31	524.42

Hearts and kisses, 
Forex Armitage

Example-->