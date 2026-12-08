<?php
$menuItems = [
    [
        'name' => 'Classic Burger',
        'description' => 'A beef burger with lettuce and burger sauce.',
        'price' => 4.50,
        'stock' => 1,
    ],
    [
        'name' => 'Veggie Burger',
        'description' => 'A vegetable patty with salad and relish.',
        'price' => 5.25,
        'stock' => 0,
    ],
     [
        'name' => 'Classic Wrap',
        'description' => 'A wrap with lettuce and burger sauce.',
        'price' => 6,
        'stock' => 1,
    ],

];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FastBurgers Menu</title>
</head>
<body>
    <main>
    <h1>FastBurgers Menu</h1>
    <?php foreach ($menuItems as $item): ?>
    <section>
        <h2><?= $item['name'] ?></h2>
        <p><?= $item['description'] ?></p>
        <p>Price: £<?= number_format($item['price'], 2) ?></p>

        <?php if ($item['stock']>0): ?>
    <p>Available</p>
<?php else: ?>
    <p>Sold out</p>
<?php endif; ?>
    </section>
<?php endforeach; ?>
</main>
    
</body>
</html>