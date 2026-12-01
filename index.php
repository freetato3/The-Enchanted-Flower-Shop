<?php include 'header.php'?>
<?php 
$username = "Nikka";
$pagbati = "Hello, " . $username;
$offer = array('Bouquet of Flowers', 3, 60, 30);

$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Enchanted Flowers</title>
</head>
<body>
    <h1><?php echo $pagbati ?>!</h1>
    <div class="savings">
        <p>Save $<?php echo $saving ?>!!</p>
    </div>
    <p>Buy <?php echo $offer[1] ?> bouquet of flowers for $<?php echo $offer_price?> instead of $<?php echo $reg_price?> :D</p>
</body>
</html>

<?php include 'footer.php'?>