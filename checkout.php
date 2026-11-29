<?php
$token = $_REQUEST['cart_token'] ?? '4c1a8c5a6c6f4b5f85df6ca8dfeba2d4';
if (ctype_xdigit($token) && strlen($token) === 32) {
    session_id($token);
}
session_start();
if (empty($_SESSION['cart'])) {
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="shop.css">
  <title>Checkout</title>
</head>
<body>
  <h1>You can't check out with an empty cart.</h1>
  <p><a href="shop.html">Back to shop</a></p>
</body>
</html>
<?php
  exit;
}
date_default_timezone_set('America/New_York');
$paid = $_SESSION['grand_total'] ?? 0;
$_SESSION['receipt_items'] = $_SESSION['cart'];
$_SESSION['receipt_total'] = $paid;
$_SESSION['receipt_date'] = date('F j, Y, g:i A');
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="shop.css">
  <title>Checkout</title>
</head>
<body>
  <h1>You have successfully checked out!</h1>
  <p>$<?php echo number_format($paid, 2); ?> will be charged to your payment method shortly.</p>
  <p><a href="receipt.php">View receipt</a></p>
  <p><a href="shop.html">Back to shop</a></p>
</body>
</html>