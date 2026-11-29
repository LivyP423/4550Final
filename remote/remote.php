<?php
session_start();
$token = '4c1a8c5a6c6f4b5f85df6ca8dfeba2d4';
$shopUrl = 'http://localhost:8000/shop.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $id = (int) $_POST['item_id'];
    $ch = curl_init($shopUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['item_id' => $id, 'cart_token' => $token]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
    header('Location: remote.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $ch = curl_init('http://localhost:8000/checkout.php');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['cart_token' => $token]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
    header('Location: remote.php');
    exit;
}

$cart = [];
$api = $shopUrl . '?api=cart&cart_token=' . $token;
$json = @file_get_contents($api);
if ($json !== false) {
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $cart = $decoded;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Livy's Laundry Remote</title>
  <link rel="stylesheet" href="remote.css">
</head>
<body>
  <div>
    <h1>Livy's Laundry Remote!</h1><br><br>
    <h2>Use the buttons on the remote to order from Livy's Luxury Laundry!</h2>
  </div>
  <div class="remote">
    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="1">
      <button type="submit" <?php echo in_array(1, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(1, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Tide"><span>Tide Detergent</span></button>
    </form>

    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="2">
      <button type="submit" <?php echo in_array(2, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(2, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Clorox"><span>Clorox Bleach</span></button>
    </form>

    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="3">
      <button type="submit" <?php echo in_array(3, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(3, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Downy"><span>Downy Fabric Softener</span></button>
    </form>

    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="4">
      <button type="submit" <?php echo in_array(4, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(4, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Snuggle"><span>Snuggle Dryer Sheets</span></button>
    </form>

    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="5">
      <button type="submit" <?php echo in_array(5, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(5, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Gain"><span>Gain Scent Beads</span></button>
    </form>

    <form method="POST" action="remote.php">
      <input type="hidden" name="item_id" value="6">
      <button type="submit" <?php echo in_array(6, $cart, true) ? 'disabled' : ''; ?>><img src="<?php echo in_array(6, $cart, true) ? 'buttonOn.png' : 'buttonOff.png'; ?>" alt="Oxiclean"><span>Oxiclean Stain Remover</span></button>
    </form>

    <form class="checkout-form" method="POST" action="remote.php">
      <input type="hidden" name="checkout" value="1">
      <button type="submit" class="checkout-btn">Checkout</button>
    </form>
  </div>
</body>
</html>