<?php
  $trx_total = count($rows);
  $qty_total = 0;
  $grand_total = 0;
  $cash_total = 0;
  $change_total = 0;
  foreach($rows as $r) {
    $qty_total += (int)$r->qty_total;
    $grand_total += (int)$r->final_price;
    $cash_total += (int)$r->cash;
    $change_total += (int)$r->remaining;
  }
?>
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1>Riwayat Transaksi</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Riwayat Transaksi</li>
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
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ccfbf1;color:#0f766e;font-size:1.2rem;"><i class="fas fa-receipt"></i></span>
          <div>
            <div class="text-muted small">Transaksi</div>
            <div class="font-weight-bold" style="font-size:1.3rem;"><?=number_format($trx_total, 0, ',', '.')?></div>
            <div class="small text-muted"><?=number_format($qty_total, 0, ',', '.')?> item terjual</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#d1fae5;color:#047857;font-size:1.2rem;"><i class="fas fa-money-bill-wave"></i></span>
          <div>
            <div class="text-muted small">Pendapatan</div>
            <div class="font-weight-bold" style="font-size:1.3rem;">Rp <?=number_format($grand_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ecfeff;color:#0e7490;font-size:1.2rem;"><i class="fas fa-cash-register"></i></span>
          <div>
            <div class="text-muted small">Tunai Diterima</div>
            <div class="font-weight-bold" style="font-size:1.3rem;">Rp <?=number_format($cash_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#fef3c7;color:#b45309;font-size:1.2rem;"><i class="fas fa-undo"></i></span>
          <div>
            <div class="text-muted small">Kembalian</div>
            <div class="font-weight-bold" style="font-size:1.3rem;">Rp <?=number_format($change_total, 0, ',', '.')?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header bg-teal d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
      <h3 class="card-title mb-0"><i class="fas fa-list mr-1"></i> Daftar Transaksi</h3>
      <a href="<?=site_url('sale')?>" class="btn btn-sm btn-light"><i class="fas fa-cash-register"></i> Buka Kasir</a>
    </div>
    <div class="card-body">
      <form method="get" action="<?=site_url('sale/history')?>" class="mb-3">
        <div class="row">
          <div class="col-lg-2 col-md-4">
            <label class="small text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start" value="<?=htmlspecialchars($start)?>" class="form-control form-control-sm">
          </div>
          <div class="col-lg-2 col-md-4">
            <label class="small text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end" value="<?=htmlspecialchars($end)?>" class="form-control form-control-sm">
          </div>
          <div class="col-lg-3 col-md-4">
            <label class="small text-muted mb-1">Kasir</label>
            <select name="user_id" class="form-control form-control-sm">
              <option value="">Semua kasir</option>
              <?php foreach($users as $u) { ?>
                <option value="<?=$u->user_id?>" <?=$user_id == $u->user_id ? 'selected' : ''?>><?=htmlspecialchars($u->name)?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-lg-3 col-md-6">
            <label class="small text-muted mb-1">Cari Invoice / Catatan</label>
            <input type="text" name="q" value="<?=htmlspecialchars($q)?>" class="form-control form-control-sm" placeholder="MP2612310001">
          </div>
          <div class="col-lg-2 col-md-6 d-flex align-items-end">
            <button class="btn btn-primary btn-sm btn-block"><i class="fas fa-filter"></i> Filter</button>
          </div>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-hover table-striped mb-0" id="history_table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Invoice</th>
              <th>Kasir</th>
              <th class="text-center">Item</th>
              <th class="text-right">Total</th>
              <th class="text-right">Tunai</th>
              <th class="text-right">Kembali</th>
              <th>Catatan</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r) { ?>
            <tr>
              <td data-order="<?=!empty($r->date) ? strtotime($r->date) : 0?>"><?=!empty($r->date) ? date('d/m/Y', strtotime($r->date)) : '-'?></td>
              <td class="font-weight-bold"><?=htmlspecialchars($r->invoice)?></td>
              <td><?=htmlspecialchars((string)$r->user_name)?></td>
              <td class="text-center"><?=number_format((int)$r->qty_total, 0, ',', '.')?></td>
              <td class="text-right">Rp <?=number_format((int)$r->final_price, 0, ',', '.')?></td>
              <td class="text-right">Rp <?=number_format((int)$r->cash, 0, ',', '.')?></td>
              <td class="text-right">Rp <?=number_format((int)$r->remaining, 0, ',', '.')?></td>
              <td class="small text-muted"><?=htmlspecialchars((string)$r->note)?></td>
              <td class="text-center text-nowrap">
                <button type="button" class="btn btn-info btn-sm btn-detail" data-id="<?=site_url('sale/invoice/'.$r->sale_id)?>" title="Detail"><i class="fa fa-eye"></i></button>
                <a href="<?=site_url('sale/cetak_struk/'.$r->sale_id)?>" target="_blank" class="btn btn-secondary btn-sm" title="Cetak struk"><i class="fa fa-print"></i></a>
                <?php if((int)$this->fungsi->user_login()->level === 1) { ?>
                <a href="<?=site_url('sale/delete/'.$r->sale_id.'?from=history')?>" class="btn btn-danger btn-sm swal-delete-link" data-title="Hapus transaksi <?=htmlspecialchars($r->invoice)?>?" title="Hapus"><i class="fa fa-trash"></i></a>
                <?php } ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<div class="modal fade" id="detail_modal">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fas fa-file-invoice"></i> Detail Transaksi</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" style="height:70vh;">
        <iframe id="detail_frame" src="" style="width:100%;height:100%;border:0;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<script>
  $(function () {
    $('#history_table').DataTable({
      paging: true,
      lengthChange: true,
      searching: true,
      ordering: true,
      info: true,
      autoWidth: false,
      responsive: true,
      order: [],
      columnDefs: [{ targets: -1, orderable: false }]
    });
  });
  $(document).on('click', '.btn-detail', function(){
    $('#detail_frame').attr('src', $(this).data('id'));
    $('#detail_modal').modal('show');
  });
</script>
