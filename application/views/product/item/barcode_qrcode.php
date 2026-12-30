<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Barcode Barang</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?=site_url('item')?>">Barang</a></li>
                    <li class="breadcrumb-item active">Barcode</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <?php
        $barcode = isset($row->barcode) ? trim((string)$row->barcode) : '';
        $has_barcode = $barcode !== '';
    ?>
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Barcode &amp; QR Code</h3>
            <a href="<?=site_url('item')?>" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-undo"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h6 class="text-muted text-uppercase font-weight-bold mb-3">Barcode</h6>
                    <?php if ($has_barcode) {
                        $generator = new Picqer\Barcode\BarcodeGeneratorPNG();
                        echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($barcode, $generator::TYPE_CODE_128_B)) . '" style="width:200px;max-width:100%;" alt="Barcode">';
                    } else {
                        echo '<span class="text-danger">Barcode tidak tersedia</span>';
                    } ?>
                    <div class="font-weight-bold mt-2 mb-3"><?=$barcode?></div>
                    <a href="<?=site_url('item/barcode_print/'.$row->item_id)?>" target="_blank"
                       class="btn btn-primary btn-sm <?=($has_barcode ? '' : 'disabled')?>">
                        <i class="fas fa-print"></i> Print
                    </a>
                </div>
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase font-weight-bold mb-3">QR Code</h6>
                    <?php if ($has_barcode) {
                        $writer = new Endroid\QrCode\Writer\PngWriter();
                        $qrCode = Endroid\QrCode\QrCode::create($barcode);
                        $result = $writer->write($qrCode);
                        $result->saveToFile('uploads/qr-code/item-'.$barcode.'.png');
                    ?>
                        <img src="<?=base_url('uploads/qr-code/item-'.$barcode.'.png')?>" style="width:200px;max-width:100%;" alt="QR Code">
                    <?php } else { ?>
                        <span class="text-danger">QR Code tidak tersedia</span>
                    <?php } ?>
                    <div class="font-weight-bold mt-2 mb-3"><?=$barcode?></div>
                    <a href="<?=site_url('item/qrcode_print/'.$row->item_id)?>" target="_blank"
                       class="btn btn-primary btn-sm <?=($has_barcode ? '' : 'disabled')?>">
                        <i class="fas fa-print"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
