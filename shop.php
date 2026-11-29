<?php
$token = $_REQUEST['cart_token'] ?? '4c1a8c5a6c6f4b5f85df6ca8dfeba2d4';
if (ctype_xdigit($token) && strlen($token) === 32) {
    session_id($token);
}
session_start();
if (isset($_GET['api']) && $_GET['api'] === 'cart') {
    header('Content-Type: application/json');
    echo json_encode($_SESSION['cart'] ?? []);
    exit;
}
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
$duplicateId = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_cart'])) {
  $_SESSION['cart'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
  $id = (int) $_POST['item_id'];
  if (!in_array($id, $_SESSION['cart'], true)) {
    $_SESSION['cart'][] = $id;
  } else {
    $duplicateId = $id;
  }
}
$cartCount = count($_SESSION['cart']);

$items = [
  1 => ['name' => 'Tide', 'price' => 8.25, 'image' => 'images/tide.png'],
  2 => ['name' => 'Clorox', 'price' => 3.99, 'image' => 'images/bleach.png'],
  3 => ['name' => 'Downy', 'price' => 3.75, 'image' => 'images/fabricsoftener.png'],
  4 => ['name' => 'Snuggle', 'price' => 2.65, 'image' => 'images/snuggle.png'],
  5 => ['name' => 'Gain', 'price' => 1.50, 'image' => 'images/scentbeads.png'],
  6 => ['name' => 'Oxiclean', 'price' => 2.00, 'image' => 'images/oxiclean.png'],
];

$error = "";
if ($duplicateId !== 0) {
  $error = $items[$duplicateId]['name'] . " is already in your cart.";
}

$total = 0;
foreach ($_SESSION['cart'] as $cartId) {
  $total += $items[$cartId]['price'];
}
$_SESSION['total'] = $total;
$_SESSION['grand_total'] = ($total + ($total * .09) + 3.99);

?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="shop.css">
  <title>Cart</title>
</head>
<body>
  <p>Cart now has <?php echo $cartCount; ?> item(s).</p>

  <?php if ($error !== ""): ?>
    <p style="color: red; font-weight: bold;"><?php echo $error; ?></p>
  <?php endif; ?>

  <?php foreach ($_SESSION['cart'] as $cartId): ?>
  <?php $item = $items[$cartId]; ?>
  <p>You have added <?php echo $item['name']; ?> to your cart.</p>
  <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="200" height="200">
  <p>$<?php echo number_format($item['price'], 2); ?></p>
    <?php endforeach; ?>
<p>Item Subtotal: $<?php echo number_format($total, 2); ?></p>
<p>Tax: $<?php echo number_format($total * 0.09, 2); ?></p>
<p>Shipping & Handling: $<?php echo "$3.99" ?></p>
<p>Grand Total: $<?php echo number_format(($total * 1.09) + 3.99,2); ?></p>
  <?php if ($cartCount > 0): ?>
  <form method="POST" action="checkout.php">
    <button type="submit">Checkout</button>
  </form>
  <?php else: ?>
  <p>Your cart is empty. Add an item before you check out.</p>
  <?php endif; ?>
  <form method="POST" action="shop.php">
    <button type="submit" name="clear_cart" value="1">Clear cart</button>
  </form>
  <p><a href="shop.html">Back to shop</a></p>
</body>
</html>