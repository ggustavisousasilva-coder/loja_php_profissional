<?php
$produtos=[
["Moto G05","899.90"],
["Tablet","499.90"],
["Fone Bluetooth","89.90"]
];
?>
<!DOCTYPE html><html><body>
<h2>Produtos</h2>
<?php foreach($produtos as $p){ ?>
<p><?php echo $p[0]; ?> - R$ <?php echo $p[1]; ?></p>
<?php } ?>
</body></html>
