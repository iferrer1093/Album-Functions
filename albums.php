<?php
declare(strict_types = 1);

$albums = [
    'Whats Going On' => ['artist' => 'Marvin Gaye', 'price' => 25.00, 'stock' => 5],
    'Abbey Road' => ['artist' => 'The Beatles', 'price' => 30.00, 'stock' => 12],
    'Rumours' => ['artist' => 'Fleetwood Mac', 'price' => 22.50, 'stock' => 8],
    'Thriller' => ['artist' => 'Michael Jackson', 'price' => 28.00, 'stock' => 20],
    'Nevermind' => ['artist' => 'Nirvana', 'price' => 27.00, 'stock' => 3]
];

$tax = 15;

function get_reorder_message(int $stock): string {
    return ($stock < 10) ? 'Yes' : 'No';
}

function get_total_value(float $price, int $quantity): float {
    return $price * $quantity;
}

function get_tax_due(float $price, int $quantity, int $tax = 0): float {
    return ($price * $quantity) * ($tax / 100);
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Vinyl Record Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>The Vinyl Record Store</h1>
    <h2>Inventory Control</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Album</th>
            <th>Artist</th>
            <th>Stock</th>
            <th>Reorder?</th>
            <th>Total Value ($)</th>
            <th>Tax Due ($)</th>
        </tr>
        <?php foreach ($albums as $album_name => $data) { ?>
        <tr>
            <td><?= $album_name ?></td>
            <td><?= $data['artist'] ?></td>
            <td><?= $data['stock'] ?></td>
            <td><?= get_reorder_message($data['stock']) ?></td>
            <td><?= get_total_value($data['price'], $data['stock']) ?></td>
            <td><?= get_tax_due($data['price'], $data['stock'], $tax) ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
