<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Livy's Laundry Remote</title>
  <link rel="stylesheet" href="remote.css">
</head>
<body>
  <label>
    <h1>Livy's Laundry Remote!</h1><br><br>
    <h2>Use the buttons on the remote to order from Livy's Luxury Laundry!</h2>
  </label>
  <div class="remote">
    <button type="submit">
      <img src="buttonOff.png" alt="Tide">
      <span>TIDE DETERGENT</span>
    </button>
    <form method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/shop.php">
      <input type="hidden" name="item_id" value="2">
      <button type="submit"><img src="buttonOff.png" alt="Clorox"></button>
    </form>

    <form method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/shop.php">
      <input type="hidden" name="item_id" value="3">
      <button type="submit"><img src="buttonOff.png" alt="Downy"></button>
    </form>

    <form method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/shop.php">
      <input type="hidden" name="item_id" value="4">
      <button type="submit"><img src="buttonOff.png" alt="Snuggle"></button>
    </form>

    <form method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/shop.php">
      <input type="hidden" name="item_id" value="5">
      <button type="submit"><img src="buttonOff.png" alt="Gain"></button>
    </form>

    <form method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/shop.php">
      <input type="hidden" name="item_id" value="6">
      <button type="submit"><img src="buttonOff.png" alt="Oxiclean"></button>
    </form>
    <form class="checkout-form" method="POST" action="https://psychic-bassoon-jjpxjvp9x6q7cqvqq-8000.app.github.dev/checkout.php">
    <button type="submit" class="checkout-btn">Checkout</button>
    </form>
  </div>\
  
</body>
</html>