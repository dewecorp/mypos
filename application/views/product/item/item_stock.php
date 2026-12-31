<?php
  $total_item = count($row);
  $stock_value = 0;
  $out_count = 0;
  $low_count = 0;
  foreach($row as $r) {
    $s = (int)$r->stock;
    $stock_value += ((int)$r->price * $s);
    if($s <= 0) { $out_count++; }
    elseif($s < 5) { $low_count++; }
  }
?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1>Stok Barang</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Stok Barang</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <?php $this->view('messages') ?>
  <div class="row">
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ccfbf1;color:#0f766e;font-size:1.2rem;"><i class="fas fa-archive"></i></span>
          <div>
            <div class="text-muted small">Jumlah Barang</div>
            <div class="font-weight-bold" style="font-size:1.3rem;" id="sum_item"><?=number_format($total_item, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#d1fae5;color:#047857;font-size:1.2rem;"><i class="fas fa-coins"></i></span>
          <div>
            <div class="text-muted small">Nilai Stok</div>
            <div class="font-weight-bold" style="font-size:1.3rem;" id="sum_value">Rp <?=number_format($stock_value, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#fee2e2;color:#b91c1c;font-size:1.2rem;"><i class="fas fa-exclamation-triangle"></i></span>
          <div>
            <div class="text-muted small">Stok Habis</div>
            <div class="font-weight-bold" style="font-size:1.3rem;" id="sum_out"><?=number_format($out_count, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#fef3c7;color:#b45309;font-size:1.2rem;"><i class="fas fa-battery-quarter"></i></span>
          <div>
            <div class="text-muted small">Stok Menipis (&lt; 5)</div>
            <div class="font-weight-bold" style="font-size:1.3rem;" id="sum_low"><?=number_format($low_count, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-teal d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
      <h3 class="card-title mb-0"><i class="fas fa-boxes mr-1"></i> Daftar Stok</h3>
      <div class="d-flex align-items-center" style="gap:.5rem">
        <select id="status_filter" class="form-control form-control-sm" style="width:auto">
          <option value="">Semua status</option>
          <option value="aman">Aman</option>
          <option value="menipis">Menipis</option>
          <option value="habis">Habis</option>
        </select>
        <a href="<?=site_url('item')?>" class="btn btn-sm btn-light"><i class="fas fa-archive"></i> Data Barang</a>
      </div>
    </div>
    <div class="card-body">
      <?php if(!$can_edit) { ?>
        <div class="alert alert-info py-2 small"><i class="fas fa-info-circle"></i> Hanya admin yang dapat mengubah stok. Anda dapat melihat daftar stok.</div>
      <?php } ?>
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0" id="stock_table">
          <thead>
            <tr>
              <th>Barang</th>
              <th class="text-right">Harga</th>
              <th class="text-center" style="width:150px">Stok</th>
              <th class="text-right">Nilai Stok</th>
              <th class="text-center">Status</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($row as $r) {
              $s = (int)$r->stock;
              if($s <= 0) { $status = 'habis'; $label = 'Habis'; $cls = 'badge-danger'; }
              elseif($s < 5) { $status = 'menipis'; $label = 'Menipis'; $cls = 'badge-warning'; }
              else { $status = 'aman'; $label = 'Aman'; $cls = 'badge-success'; }
            ?>
            <tr data-item-id="<?=$r->item_id?>" data-status="<?=$status?>" data-price="<?=(int)$r->price?>">
              <td>
                <div class="font-weight-bold"><?=htmlspecialchars($r->name)?></div>
                <div class="small text-muted"><?=htmlspecialchars($r->barcode)?></div>
              </td>
              <td class="text-right">Rp <?=number_format((int)$r->price, 0, ',', '.')?></td>
              <td class="text-center">
                <?php if($can_edit) { ?>
                <div class="input-group input-group-sm">
                  <input type="number" min="0" class="form-control text-center stock-input" value="<?=$s?>" data-id="<?=$r->item_id?>">
                  <div class="input-group-append">
                    <button type="button" class="btn btn-primary btn-save-stock" data-id="<?=$r->item_id?>" title="Simpan stok"><i class="fas fa-check"></i></button>
                  </div>
                </div>
                <?php } else { ?>
                  <span class="stock-val font-weight-bold"><?=$s?></span>
                <?php } ?>
              </td>
              <td class="text-right value-cell">Rp <?=number_format((int)$r->price * $s, 0, ',', '.')?></td>
              <td class="text-center"><span class="badge <?=$cls?> status-badge"><?=$label?></span></td>
              <td class="text-center text-nowrap">
                <a href="<?=site_url('item/edit/'.$r->item_id)?>" class="btn btn-primary btn-sm" title="Edit barang"><i class="fa fa-edit"></i></a>
                <a href="<?=site_url('item/barcode_qrcode/'.$r->item_id)?>" class="btn btn-secondary btn-sm" title="Barcode"><i class="fa fa-barcode"></i></a>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <?php if($can_edit) { ?>
      <div class="small text-muted mt-2"><i class="fas fa-lightbulb"></i> Ubah angka stok lalu klik <i class="fas fa-check"></i> untuk menyimpan per barang.</div>
      <?php } ?>
    </div>
  </div>
</section>
<script>
  function rupiah(n) { return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function stockStatus(qty) {
    if(qty <= 0) { return { key: 'habis', label: 'Habis', cls: 'badge-danger' }; }
    if(qty < 5) { return { key: 'menipis', label: 'Menipis', cls: 'badge-warning' }; }
    return { key: 'aman', label: 'Aman', cls: 'badge-success' };
  }
  function recalcSummary() {
    var value = 0, out = 0, low = 0;
    $('#stock_table tbody tr').each(function(){
      var price = parseInt($(this).data('price') || 0);
      var el = $(this).find('.stock-input');
      var qty = el.length ? parseInt(el.val()) : parseInt($(this).find('.stock-val').text());
      if(isNaN(qty)) { qty = 0; }
      value += price * qty;
      if(qty <= 0) { out++; } else if(qty < 5) { low++; }
    });
    $('#sum_value').text('Rp ' + rupiah(value));
    $('#sum_out').text(rupiah(out));
    $('#sum_low').text(rupiah(low));
  }
  $(function () {
    var table = $('#stock_table').DataTable({
      paging: true,
      lengthChange: true,
      searching: true,
      ordering: true,
      info: true,
      autoWidth: false,
      responsive: true
    });
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
      if(settings.nTable.id !== 'stock_table') { return true; }
      var want = $('#status_filter').val();
      if(!want) { return true; }
      var node = table.row(dataIndex).node();
      return $(node).data('status') === want;
    });
    $('#status_filter').on('change', function(){ table.draw(); });
    $(document).on('click', '.btn-save-stock', function(){
      var btn = $(this);
      var id = btn.data('id');
      var input = $('.stock-input[data-id="'+id+'"]');
      var qty = parseInt(input.val());
      if(isNaN(qty) || qty < 0) { qty = 0; }
      btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
      $.ajax({
        url: '<?=site_url('item/update_stock')?>',
        method: 'POST',
        data: { id: id, stock: qty },
        dataType: 'json',
        success: function(res){
          if(res && res.success) {
            var tr = input.closest('tr');
            var price = parseInt(tr.data('price') || 0);
            var st = stockStatus(qty);
            tr.attr('data-status', st.key);
            tr.find('.value-cell').text('Rp ' + rupiah(price * qty));
            tr.find('.status-badge').removeClass('badge-danger badge-warning badge-success').addClass(st.cls).text(st.label);
            recalcSummary();
            table.draw(false);
            if(window.toastr) { toastr.success('Stok tersimpan', '', {timeOut: 1200}); }
          } else {
            if(window.toastr) { toastr.error((res && res.message) ? res.message : 'Gagal menyimpan stok'); }
          }
        },
        error: function(){
          if(window.toastr) { toastr.error('Gagal menyimpan stok'); }
        },
        complete: function(){
          btn.prop('disabled', false).html('<i class="fas fa-check"></i>');
        }
      });
    });
  });
</script>
