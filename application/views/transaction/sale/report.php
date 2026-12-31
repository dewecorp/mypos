<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1>Laporan Penjualan</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right mb-0">
          <li class="breadcrumb-item"><a href="<?=site_url('dashboard')?>">Dashboard</a></li>
          <li class="breadcrumb-item active">Laporan Penjualan</li>
        </ol>
      </div>
    </div>
  </div>
</section>
<section class="content">
  <?php $report_total = 0; foreach($rows as $r) { $report_total += (int)$r->final_price; } ?>
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#ccfbf1;color:#0f766e;font-size:1.2rem;"><i class="fas fa-receipt"></i></span>
          <div>
            <div class="text-muted small">Jumlah Transaksi</div>
            <div class="font-weight-bold" style="font-size:1.4rem;"><?=count($rows)?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body d-flex align-items-center">
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center mr-3" style="width:48px;height:48px;background:#d1fae5;color:#047857;font-size:1.2rem;"><i class="fas fa-money-bill-wave"></i></span>
          <div>
            <div class="text-muted small">Total Pendapatan</div>
            <div class="font-weight-bold" style="font-size:1.4rem;">Rp <?=number_format($report_total, 0, ",", ".")?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <form method="get" action="<?=site_url('sale/report')?>">
        <div class="row">
          <div class="col-md-3">
            <label>Dari Tanggal</label>
            <input type="date" name="start" value="<?=$start?>" class="form-control">
          </div>
          <div class="col-md-3">
            <label>Sampai Tanggal</label>
            <input type="date" name="end" value="<?=$end?>" class="form-control">
          </div>
          <div class="col-md-3 align-self-end">
            <button class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
          </div>
        </div>
      </form>
      <hr>
      <?php $__canDel = (int)$this->fungsi->user_login()->level === 1; ?>
      <table class="table table-bordered table-striped" id="report_table">
        <thead>
          <tr>
            <?php if($__canDel) { ?><th><input type="checkbox" id="check_all"></th><?php } ?>
            <th>Tanggal</th>
            <th>Invoice</th>
            <th>Kasir</th>
            <th>Grand Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($rows as $r) { ?>
          <tr>
            <?php if($__canDel) { ?><td><input type="checkbox" class="row_check" value="<?=$r->sale_id?>"></td><?php } ?>
            <td><?=!empty($r->date) ? date('d/m/Y', strtotime($r->date)) : '-'?></td>
            <td><?=$r->invoice?></td>
            <td><?=$r->user_name?></td>
            <td>Rp <?=number_format((int)$r->final_price, 0, ",", ".")?></td>
            <td>
              <button type="button" class="btn btn-sm btn-info btn-detail" data-id="<?=site_url('sale/invoice/'.$r->sale_id)?>" title="Detail"><i class="fa fa-eye"></i></button>
              <?php if($__canDel) { ?>
              <a href="<?=site_url('sale/delete/'.$r->sale_id)?>" class="btn btn-sm btn-danger swal-delete-link" data-title="Hapus transaksi <?=$r->invoice?>?" title="Hapus"><i class="fa fa-trash"></i></a>
              <?php } ?>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
      <div class="mt-2">
        <?php if($__canDel) { ?><button type="button" class="btn btn-danger" id="delete_selected">Hapus Terpilih</button><?php } ?>
      </div>
    </div>
  </div>
</section>
<div class="modal fade" id="detail_modal">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fas fa-file-invoice"></i> Detail Transaksi</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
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
    $('#report_table').DataTable({
      paging: true,
      lengthChange: true,
      searching: true,
      ordering: true,
      info: true,
      autoWidth: true,
      responsive: true
    });
  });
  $(document).on('click', '.btn-detail', function(){
    $('#detail_frame').attr('src', $(this).data('id'));
    $('#detail_modal').modal('show');
  });
  $('#check_all').on('change', function(){
    var checked = $(this).is(':checked');
    $('.row_check').prop('checked', checked);
  });
  $(document).on('click', '.btn-delete', function(){
    var id = $(this).data('id');
    var inv = $(this).data('invoice');
    Swal.fire({
      title: 'Hapus transaksi '+inv+'?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then(function(res){
      if(res.isConfirmed) {
        $.ajax({
          url: '<?=site_url('sale/delete_one')?>',
          method: 'POST',
          data: { id: id },
          dataType: 'json',
          success: function(r){
            if(r && r.success) {
              Swal.fire({title:'Berhasil dihapus', icon:'success', timer:1200, showConfirmButton:false}).then(function(){ location.reload(); });
            } else {
              Swal.fire({title:(r && r.message ? r.message : 'Gagal menghapus'), icon:'error'});
            }
          },
          error: function(){
            Swal.fire({title:'Gagal menghapus', icon:'error'});
          }
        });
      }
    });
  });
  $('#delete_selected').on('click', function(){
    var ids = $('.row_check:checked').map(function(){ return parseInt($(this).val()); }).get();
    if(ids.length === 0) {
      Swal.fire({title:'Tidak ada data dipilih', icon:'info', timer:1500, showConfirmButton:false});
      return;
    }
    Swal.fire({
      title: 'Hapus '+ids.length+' transaksi terpilih?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus',
      cancelButtonText: 'Batal'
    }).then(function(res){
      if(res.isConfirmed) {
        $.ajax({
          url: '<?=site_url('sale/delete_bulk')?>',
          method: 'POST',
          data: { ids: ids },
          dataType: 'json',
          traditional: true,
          success: function(r){
            if(r && r.success) {
              Swal.fire({title:'Berhasil dihapus', icon:'success', timer:1500, showConfirmButton:false}).then(function(){ location.reload(); });
            } else {
              Swal.fire({title:(r && r.message ? r.message : 'Gagal menghapus'), icon:'error'});
            }
          },
          error: function(){
            Swal.fire({title:'Gagal menghapus', icon:'error'});
          }
        });
      }
    });
  });
</script>
