<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>

<style>
    .card-barcode {
        display: inline-block;
        padding: 15px;
        border: 1px solid black;
    }
</style>

<head>
    <title>Laporan</title>
</head>

<body>
    <?php foreach ($Barcode as $key) : ?>
        <div class="card-barcode">
            <?php
            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
            $htmlBarcode = $generator->getBarcode('123456789', $generator::TYPE_CODE_128);
            ?>
            <div class="barcode"><?= $htmlBarcode ?></div>
            <div class="Kode_Produk"><?= $key ?></div>
        </div>
    <?php endforeach; ?>
</body>

</html>