<?php require 'header.php' ?>
<?php 
$user = "Nikka";
$greet = "Hello";

if ($user) {
    $greet = "Hello, " . $user . "!";
}

$product = "Bouquet of Flowers";
$cost = 300;

$total = [];
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * $i;
    $totals[$i] = $subtotal - $discount; 
}

?>
<body>
    <p><?php echo $greet ?></p>
    <h1><?php echo $product ?></h1>

    <table>
        <tr>
            <th>Bouquets</th>
            <th>Prices</th>
            <?php foreach ($totals as $quantity => $price) { ?>
        </tr>

        <tr>
            <td><?= $quantity ?> flowers <?= ($quantity == 1) ? "" : "s"?></td>
            <td>$<?= number_format($price, 2)?></td>
        </tr>
        <?php } ?>
    </table>
</body>
<?php require 'footer.php' ?>