<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1><?=$page == 'add' ? 'Tambah Barang' : 'Edit Barang'?></h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="<?=site_url('item')?>">Data Barang</a></li>
          <li class="breadcrumb-item active"><?=$page == 'add' ? 'Tambah' : 'Edit'?></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <?php $this->view('messages') ?>
  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-archive mr-1" style="color:var(--brand)"></i> Data Barang</h3>
        </div>
        <div class="card-body">
          <?=form_open('item/process')?>
            <input type="hidden" name="id" value="<?=$row->item_id?>">
            <div class="form-group">
              <label>Barcode</label>
              <input type="text" name="barcode" value="<?=$row->barcode?>" class="form-control" autocomplete="off" <?=$page == 'edit' ? 'readonly' : ''?> placeholder="Scan barcode atau kosongkan untuk otomatis">
              <small class="form-text text-muted">Kosongkan agar sistem membuat barcode otomatis.</small>
            </div>
            <div class="form-group">
              <label>Nama Barang <span class="text-danger">*</span></label>
              <input type="text" name="product_name" value="<?=$row->name?>" class="form-control" required autofocus>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Harga <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                    <input type="number" name="price" value="<?=$row->price?>" min="0" class="form-control" required>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Stok</label>
                  <input type="number" name="stock" value="<?=isset($row->stock) ? $row->stock : 0?>" min="0" class="form-control">
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-between mt-3">
              <a href="<?=site_url('item')?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
              <button type="submit" name="<?=$page == 'add' ? 'add' : 'edit'?>" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Simpan
              </button>
            </div>
          <?=form_close()?>
        </div>
      </div>
    </div>
  </div>
</section>
