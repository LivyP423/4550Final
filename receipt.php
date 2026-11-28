<?php
session_start();

$items = [
  1 => ['name' => 'Tide', 'price' => 8.25, 'image' => 'images/tide.png'],
  2 => ['name' => 'Clorox', 'price' => 3.99, 'image' => 'images/bleach.png'],
  3 => ['name' => 'Downy', 'price' => 3.75, 'image' => 'images/fabricsoftener.png'],
  4 => ['name' => 'Snuggle', 'price' => 2.65, 'image' => 'images/snuggle.png'],
  5 => ['name' => 'Gain', 'price' => 1.50, 'image' => 'images/scentbeads.png'],
  6 => ['name' => 'Oxiclean', 'price' => 2.00, 'image' => 'images/oxiclean.png'],
];

$receiptItems = $_SESSION['receipt_items'] ?? [];
$receiptTotal = $_SESSION['receipt_total'] ?? 0;
$receiptDate = $_SESSION['receipt_date'] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="shop.css">
  <title>Receipt</title>
</head>
<body>
  <h1>Receipt</h1>

  <?php if (empty($receiptItems)): ?>
    <p>No receipt found. Check out first.</p>
  <?php else: ?>
    <p>Order date: <?php echo $receiptDate; ?></p>

    <?php foreach ($receiptItems as $cartId): ?>
      <?php $item = $items[$cartId]; ?>
      <p><?php echo $item['name']; ?> — $<?php echo number_format($item['price'], 2); ?></p>
      <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" width="200" height="200">
    <?php endforeach; ?>

    <p>Total: $<?php echo number_format($receiptTotal, 2); ?></p>
  <?php endif; ?>

  <p><a href="shop.html">Back to shop</a></p>
</body>
</html>