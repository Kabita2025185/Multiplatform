<?php
$orders = [
    [
        'number' => 101,
        'date'=> '28 November 2026',
        'total' => 8.50,
    ],
    [
        'number' => 102,
        'date'=> '29 December 2026',
        'total' => 9.50,

    ]
    
    
]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
</head>
<body>
    <!-- this is where the details od each page will be displayed -->
        <h1>My Orders</h1>
        <ul> 
            <?php if (empty($orders)) : ?>
                    <p> You have no order yet .</p>
                    <?php else: ?>
            <?php foreach ($orders as $order): ?>
                
        <li>
            Order <?= $order['number'] ?> –
            <?= $order['date'] ?> –
            £<?= number_format($order['total'], 2) ?>
        </li>
         <?php endforeach; ?>
        
         <?php endif; ?>

           </ul>
        
         </body>
         </html>