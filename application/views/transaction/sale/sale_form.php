<section class="content sale-page">
  <div class="row">
    <div class="col-lg-7 col-xl-8">
      <div class="card card-modern mb-3">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
          <h3 class="card-title"><i class="fas fa-cash-register mr-1" style="color:var(--brand)"></i> Informasi Transaksi</h3>
          <div class="pos-hotkeys">
            <span class="chip"><kbd>F2</kbd> Cari</span>
            <span class="chip"><kbd>F3</kbd> Cek Harga</span>
            <span class="chip"><kbd>F8</kbd> Tahan</span>
            <span class="chip"><kbd>F9</kbd> Bayar</span>
            <span class="chip"><kbd>F1</kbd> Bantuan</span>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 form-group">
              <label for="date" class="field-label">Tanggal</label>
              <input type="date" id="date" value="<?=date('Y-m-d')?>" class="form-control input-modern">
            </div>
            <div class="col-md-4 form-group">
              <label for="user" class="field-label">Kasir</label>
              <input type="text" id="user" value="<?=$this->fungsi->user_login()->name?>" class="form-control input-modern" readonly>
            </div>
            <div class="col-md-4 form-group">
              <label for="customer" class="field-label">Pelanggan</label>
              <input type="text" id="customer" class="form-control input-modern" placeholder="Nama pelanggan (opsional)...">
            </div>
          </div>
          <div class="row align-items-end">
            <div class="col-md-5 form-group mb-md-0">
              <label for="barcode" class="field-label">Barcode <span class="text-muted font-weight-normal">(Enter = tambah, F3 = cek harga)</span></label>
              <div class="input-group">
                <input type="text" id="barcode" class="form-control input-modern" autofocus autocomplete="off" placeholder="Scan / ketik barcode...">
                <div class="input-group-append">
                  <button type="button" class="btn btn-info" id="check_price" title="Cek Harga (F3)">
                    <i class="fa fa-tag"></i>
                  </button>
                  <button type="button" class="btn btn-primary ml-1" id="open_item_modal" data-toggle="modal" data-target="#modal-item" title="Cari Barang (F2)">
                    <i class="fa fa-search"></i>
                  </button>
                </div>
              </div>
            </div>
            <div class="col-md-2 form-group mb-md-0">
              <label for="qty" class="field-label">Jumlah</label>
              <input type="number" id="qty" value="1" min="1" class="form-control input-modern text-center">
            </div>
            <div class="col-md-5 form-group mb-md-0">
              <button type="button" id="add_cart" class="btn btn-primary btn-block btn-rounded">
                <i class="fa fa-cart-plus"></i> Tambah ke Keranjang
              </button>
            </div>
          </div>
          <input type="hidden" id="item_id">
          <input type="hidden" id="item_name">
          <input type="hidden" id="price">
          <input type="hidden" id="item_stock" value="0">
        </div>
      </div>

      <div class="card card-modern mb-3">
        <div class="card-header">
          <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:.5rem">
            <h3 class="card-title"><i class="fas fa-shopping-cart mr-1" style="color:var(--brand)"></i> Keranjang Belanja <span class="badge badge-primary ml-1" id="cart_badge">0 item</span></h3>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_history" data-toggle="modal" data-target="#history_modal">
              <i class="fa fa-history"></i> Riwayat
            </button>
          </div>
        </div>
        <div class="card-body table-responsive p-0">
          <table class="table cart-table table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Barcode</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jml</th>
                <?php if($discount_enabled) { ?>
                <th width="16%" class="disc-col">Diskon</th>
                <?php } ?>
                <th width="15%">Total</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="cart_table">
              <tr>
                <td colspan="<?= $discount_enabled ? 9 : 8 ?>" class="text-center py-4 text-muted">Belum ada item di keranjang</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-5 col-xl-4">
      <div class="pos-side">
        <div class="card card-modern mb-3">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-1" style="color:var(--brand)"></i> Ringkasan & Pembayaran</h3>
          </div>
          <div class="card-body">
            <div class="summarizer mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="info-label">Invoice</span>
                <span class="info-val" id="invoice"><?=$invoice?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="info-label">Jumlah Item</span>
                <span class="info-val" id="item_count">0</span>
              </div>
              <div class="d-flex justify-content-between align-items-end">
                <span class="info-label">Total</span>
                <span class="total-badge" id="grand_total2">0</span>
              </div>
            </div>

            <div class="row mb-2 align-items-center">
              <label for="sub_total" class="col-6 field-label">Sub Total</label>
              <div class="col-6">
                <input type="text" id="sub_total" value="" class="form-control input-modern text-right font-weight-bold" readonly data-raw="0">
              </div>
            </div>
            <?php if($discount_enabled && $auto_discount_percent > 0) { ?>
            <div class="row mb-2 align-items-center">
              <label class="col-6 field-label">Diskon Otomatis</label>
              <div class="col-6">
                <input type="text" id="auto_disc" value="0" class="form-control input-modern text-right font-weight-bold text-info" readonly data-raw="0">
              </div>
            </div>
            <?php } ?>
            <?php if($discount_enabled) { ?>
            <div class="row mb-2 align-items-center">
              <label for="discount" class="col-6 field-label">Diskon Manual</label>
              <div class="col-6">
                <input type="number" id="discount" value="0" min="0" class="form-control input-modern text-right">
              </div>
            </div>
            <?php } ?>
            <div class="row mb-3 align-items-center">
              <label for="grand_total" class="col-6 field-label font-weight-bold">Total Akhir</label>
              <div class="col-6">
                <input type="text" id="grand_total" class="form-control input-modern text-right font-weight-bold" readonly data-raw="0">
              </div>
            </div>

            <hr class="my-3">

            <div class="row mb-2 align-items-center">
              <label for="cash" class="col-6 field-label">Tunai</label>
              <div class="col-6">
                <input type="text" id="cash" value="0" class="form-control input-modern text-right" data-raw="0" inputmode="numeric">
              </div>
            </div>
            <div class="cash-quick d-flex flex-wrap mb-2" style="gap:.35rem">
              <button type="button" class="btn btn-outline-secondary quick-cash" data-cash="20000">20rb</button>
              <button type="button" class="btn btn-outline-secondary quick-cash" data-cash="50000">50rb</button>
              <button type="button" class="btn btn-outline-secondary quick-cash" data-cash="100000">100rb</button>
              <button type="button" class="btn btn-outline-secondary quick-cash" data-cash="exact">Uang Pas</button>
              <button type="button" class="btn btn-outline-secondary quick-cash" data-cash="0"><i class="fa fa-eraser"></i></button>
            </div>
            <div class="row mb-3 align-items-center">
              <label for="Change" class="col-6 field-label font-weight-bold">Kembalian</label>
              <div class="col-6">
                <input type="text" id="Change" class="form-control input-modern text-right font-weight-bold text-success" data-raw="0" readonly>
              </div>
            </div>

            <label for="note" class="field-label d-block mb-1">Catatan</label>
            <textarea id="note" rows="2" class="form-control input-modern" placeholder="Catatan transaksi (opsional)..."></textarea>
          </div>
        </div>

        <div class="card card-modern mb-3">
          <div class="card-body pos-actions">
            <button id="process_payment" class="btn btn-success btn-block btn-rounded" title="Proses Bayar (F9)">
              <i class="fa fa-paper-plane"></i> Proses Bayar <small class="font-weight-normal">(F9)</small>
            </button>
            <div class="d-flex" style="gap:.5rem">
              <button id="hold_transaction" class="btn btn-info btn-block btn-rounded mb-2" title="Tahan transaksi (F8)">
                <i class="fa fa-pause-circle"></i> Tahan <span class="badge badge-light" id="hold_badge">0</span>
              </button>
              <button id="resume_transaction" class="btn btn-outline-secondary btn-block btn-rounded mb-2" data-toggle="modal" data-target="#hold_modal" title="Antrian transaksi ditahan">
                <i class="fa fa-list"></i> Antrian
              </button>
            </div>
            <button id="reset_transaction" class="btn btn-secondary btn-block btn-rounded">
              <i class="fa fa-refresh"></i> Reset
            </button>
            <button id="cancel_payment" class="btn btn-warning btn-block btn-rounded">
              <i class="fa fa-ban"></i> Batal
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

    <div class="modal fade" id="invoice_modal">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Invoice</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="height:75vh">
            <iframe id="invoice_frame" src="" style="width:100%; height:100%; border:0;"></iframe>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
    
    <div class="modal fade" id="history_modal">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title"><i class="fa fa-history mr-1"></i> Riwayat Penjualan - Edit Jika Ada Kesalahan</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="max-height:65vh;overflow:auto;">
            <div class="alert alert-info py-2 small"><i class="fa fa-info-circle"></i> Klik <b>Edit</b> untuk koreksi barang salah. Klik <b>Lihat</b> untuk struk.</div>
            <table class="table table-bordered table-striped" id="history_table" style="width:100%">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Invoice</th>
                  <th>Kasir</th>
                  <th>Total</th>
                  <th style="width:190px">Aksi</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="detail_modal">
      <div class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Detail Transaksi</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" style="height:70vh">
            <iframe id="detail_frame" src="" style="width:100%;height:100%;border:0;"></iframe>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
<div class="modal fade" id="modal-item">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fa fa-search mr-1"></i> Cari Barang <small class="text-muted font-weight-normal ml-1">(F2)</small></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="text-muted small mb-2"><i class="fa fa-info-circle"></i> Ketik nama/barcode untuk menyaring. Tekan <kbd>Enter</kbd> untuk memilih hasil teratas.</p>
        <table class="table table-bordered table-striped" id="item_table">
          <thead>
            <tr>
              <th>Barcode</th>
              <th>Nama</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($items as $it) { ?>
            <tr>
              <td><?=$it->barcode?></td>
              <td><?=$it->name?></td>
              <td>Rp <?=number_format($it->price, 0, ',', '.')?></td>
              <td><?=isset($it->stock) ? (int)$it->stock : 0?></td>
              <td>
                <button type="button"
                  class="btn btn-primary btn-sm select-item"
                  data-item_id="<?=$it->item_id?>"
                  data-barcode="<?=$it->barcode?>"
                  data-name="<?=$it->name?>"
                  data-price="<?=$it->price?>"
                  data-stock="<?=isset($it->stock) ? (int)$it->stock : 0?>">
                  Pilih
                </button>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="price_modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fa fa-tag mr-1"></i> Cek Harga <small class="text-muted font-weight-normal ml-1">(F3)</small></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info py-2 small mb-3"><i class="fa fa-info-circle"></i> Mode tanya harga. Pencarian di sini <b>tidak mengubah keranjang</b> yang sedang berjalan.</div>
        <div class="input-group">
          <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
          <input type="text" id="price_search" class="form-control" autocomplete="off" placeholder="Scan barcode atau ketik nama barang...">
        </div>
        <div id="price_results" class="mt-3" style="max-height:300px;overflow:auto;"></div>
        <div id="price_detail" class="price-detail-box mt-3" style="display:none;">
          <div class="d-flex justify-content-between align-items-start" style="gap:1rem">
            <div>
              <div id="pd_name" class="font-weight-bold" style="font-size:1.05rem"></div>
              <div id="pd_meta" class="text-muted small"></div>
            </div>
            <div class="text-right">
              <div class="price-big" id="pd_price"></div>
              <div id="pd_stock" class="small text-muted"></div>
            </div>
          </div>
          <div class="mt-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">Tekan <kbd>Enter</kbd> untuk tambah ke keranjang</small>
            <button type="button" class="btn btn-primary btn-sm" id="pd_add"><i class="fa fa-cart-plus"></i> Tambah ke Keranjang</button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="hold_modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fa fa-pause-circle mr-1"></i> Antrian Transaksi Ditahan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div id="hold_list"></div>
        <div id="hold_empty" class="text-center text-muted py-4"><i class="fa fa-inbox fa-2x mb-2 d-block"></i>Belum ada transaksi ditahan.</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="help_modal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fa fa-keyboard mr-1"></i> Pintasan Kasir <small class="text-muted font-weight-normal ml-1">(F1)</small></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <table class="table table-sm table-borderless pos-help-table mb-0">
          <tbody>
            <tr><td width="130"><kbd>F1</kbd></td><td>Tampilkan bantuan pintasan ini</td></tr>
            <tr><td><kbd>F2</kbd></td><td>Cari barang berdasarkan nama/barcode</td></tr>
            <tr><td><kbd>F3</kbd></td><td>Cek harga tanpa mengubah keranjang</td></tr>
            <tr><td><kbd>F4</kbd></td><td>Fokus ke kolom jumlah</td></tr>
            <tr><td><kbd>F6</kbd></td><td>Fokus ke kolom tunai</td></tr>
            <tr><td><kbd>F8</kbd></td><td>Tahan transaksi (parkir bon)</td></tr>
            <tr><td><kbd>F9</kbd></td><td>Proses pembayaran</td></tr>
            <tr><td><kbd>Enter</kbd></td><td>Di kolom barcode: cari lalu tambah ke keranjang</td></tr>
            <tr><td><kbd>Ctrl</kbd> + <kbd>Enter</kbd></td><td>Cek harga dari kolom barcode</td></tr>
            <tr><td><kbd>Esc</kbd></td><td>Tutup dialog / kembali ke kolom barcode</td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
  var itemDT = null;
  $(document).ready(function() {
    itemDT = $('#item_table').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
      "order": [[1, "asc"]]
    });
    
    // Fix DataTable width issue inside modal
    $('#modal-item').on('shown.bs.modal', function () {
       itemDT.columns.adjust().responsive.recalc();
       $('#modal-item .dataTables_filter input').trigger('focus');
    });
    $('#modal-item .dataTables_filter input').on('keydown', function(e){
      if(e.key !== 'Enter') return;
      e.preventDefault();
      var nodes = itemDT.rows({search:'applied'}).nodes();
      if(nodes.length) { $(nodes[0]).find('.select-item').trigger('click'); }
    });
    $('#price_modal').on('shown.bs.modal', function () {
      $('#price_search').trigger('focus').select();
    });
    updateHoldBadge();
  });

  var cart = [];
  var DISCOUNT_ON = <?= (int)$discount_enabled ? 'true' : 'false' ?>;
  var AUTO_PERCENT = <?= (float)$auto_discount_percent ?>;
  function rupiah(n) {
    return parseInt(n || 0).toLocaleString('id-ID');
  }
  function itemDisc(it) {
    var v = parseFloat(it.disc_val || 0);
    if(it.disc_mode === 'pct') { return Math.round(parseInt(it.price) * parseInt(it.qty) * v / 100); }
    return Math.round(v);
  }
  function renderCart() {
    var tbody = $('#cart_table');
    tbody.empty();
    $('#item_count').text('0');
    $('#cart_badge').text('0 item');
    $('#sub_total').val('0').data('raw', 0);
    $('#grand_total').val('0').data('raw', 0);
    $('#grand_total2').text('0');
    $('#Change').val('0').data('raw', 0);
    if(cart.length === 0) {
      tbody.append('<tr><td colspan="'+(DISCOUNT_ON ? 9 : 8)+'" class="text-center py-4 text-muted">Belum ada item di keranjang</td></tr>');
    } else {
      var totalQty = 0;
      cart.forEach(function(it) { totalQty += parseInt(it.qty || 0); });
      $('#item_count').text(totalQty);
      $('#cart_badge').text(totalQty+' item');
      var subTotal = 0;
      cart.forEach(function(it, idx) {
        it.discount = itemDisc(it);
        var rowTotal = (parseInt(it.price) * parseInt(it.qty)) - it.discount;
        if(rowTotal < 0) rowTotal = 0;
        it.total = rowTotal;
        subTotal += rowTotal;
        var discCell = '';
        if(DISCOUNT_ON) {
          var modeRp = (it.disc_mode !== 'pct');
          discCell = '<td><div class="input-group input-group-sm">'+
            '<input type="number" class="form-control row-disc" data-index="'+idx+'" value="'+(it.disc_val||0)+'" min="0">'+
            '<select class="custom-select row-disc-mode" data-index="'+idx+'">'+
            '<option value="rp"'+(modeRp?' selected':'')+'>Rp</option>'+
            '<option value="pct"'+(modeRp?'':' selected')+'>%</option>'+
            '</select></div></td>';
        }
        var row = '<tr>'+
          '<td>'+(idx+1)+'</td>'+
          '<td>'+it.barcode+'</td>'+
          '<td>'+it.name+'</td>'+
          '<td>Rp '+rupiah(it.price)+'</td>'+
          '<td><div class="qty-group">'+
            '<button type="button" class="btn btn-outline-secondary qty-minus" data-index="'+idx+'" title="Kurangi"><i class="fa fa-minus"></i></button>'+
            '<span class="qty-val">'+it.qty+'</span>'+
            '<button type="button" class="btn btn-outline-secondary qty-plus" data-index="'+idx+'" title="Tambah"><i class="fa fa-plus"></i></button>'+
          '</div>'+
          ((it.stock > 0 && parseInt(it.qty) > it.stock) ? '<span class="stock-warn">Stok tersisa '+it.stock+'</span>' : '')+
          '</td>'+
          discCell+
          '<td class="font-weight-bold">Rp '+rupiah(rowTotal)+'</td>'+
          '<td><button class="btn btn-danger btn-sm" data-index="'+idx+'" id="del_row" title="Hapus"><i class="fa fa-trash"></i></button></td>'+
        '</tr>';
        tbody.append(row);
      });
      $('#sub_total').val(rupiah(subTotal)).data('raw', subTotal);
      var discAuto = (AUTO_PERCENT > 0) ? Math.round(subTotal * AUTO_PERCENT / 100) : 0;
      if($('#auto_disc').length) { $('#auto_disc').val(rupiah(discAuto)).data('raw', discAuto); }
      var discManual = DISCOUNT_ON ? (parseInt($('#discount').val() || 0)) : 0;
      var grand = subTotal - discAuto - discManual;
      if(grand < 0) grand = 0;
      $('#grand_total').val(rupiah(grand)).data('raw', grand);
      $('#grand_total2').text(rupiah(grand));
      var cash = parseInt($('#cash').data('raw') || 0);
      var change = cash - grand;
      $('#Change')
        .val((change < 0 ? '-' : '') + rupiah(Math.abs(change)))
        .data('raw', change)
        .toggleClass('cash-short', change < 0)
        .toggleClass('text-success', change >= 0);
    }
  }
  $('#discount').on('input', function() { renderCart(); });
  $(document).on('input change', '.row-disc, .row-disc-mode', function(){
    var i = parseInt($(this).data('index'));
    var it = cart[i];
    if(!it) return;
    if($(this).hasClass('row-disc')) { it.disc_val = $(this).val(); }
    else { it.disc_mode = $(this).val(); }
    it.discount = itemDisc(it);
    renderCart();
  });
  $('#cash').on('input', function() {
    var raw = $(this).val().replace(/\D/g, '');
    $(this).val(raw ? rupiah(raw) : '').data('raw', parseInt(raw || 0));
    renderCart();
  });
  $(document).on('click', '#del_row', function(){
    var i = parseInt($(this).data('index'));
    cart.splice(i,1);
    renderCart();
  });
  function addToCart() {
    var item_id = $('#item_id').val();
    if(item_id) {
      var bc = $('#barcode').val();
      var name = $('#item_name').val();
      var price = parseInt($('#price').val() || 0);
      var stock = parseInt($('#item_stock').val() || 0);
      var qty = parseInt($('#qty').val() || 1);
      var discount = 0;
      var total = (price * qty) - discount;
      var existingIndex = cart.findIndex(function(c){ return c.item_id == item_id; });
      if(existingIndex >= 0) {
        var existing = cart[existingIndex];
        existing.qty = existing.qty + qty;
        existing.stock = stock;
        existing.discount = itemDisc(existing);
        existing.total = (existing.price * existing.qty) - existing.discount;
        cart[existingIndex] = existing;
      } else {
        cart.push({
          item_id: parseInt(item_id),
          barcode: bc,
          name: name,
          price: price,
          stock: stock,
          qty: qty,
          disc_val: 0,
          disc_mode: 'rp',
          discount: discount,
          total: total
        });
      }
      renderCart();
      beep(true);
      $('#barcode').val('');
      $('#item_id').val('');
      $('#item_name').val('');
      $('#price').val('');
      $('#item_stock').val(0);
      $('#qty').val(1);
      $('#barcode').focus();
    } else {
      Swal.fire({title:'Silakan pilih barang terlebih dahulu', icon:'info', timer:1200, showConfirmButton:false});
    }
  }
  $('#add_cart').on('click', addToCart);
  $(document).on('click', '.qty-plus', function(){
    var i = parseInt($(this).data('index'));
    if(!cart[i]) return;
    cart[i].qty = parseInt(cart[i].qty || 0) + 1;
    renderCart();
  });
  $(document).on('click', '.qty-minus', function(){
    var i = parseInt($(this).data('index'));
    if(!cart[i]) return;
    if(parseInt(cart[i].qty) <= 1) {
      cart.splice(i,1);
    } else {
      cart[i].qty = parseInt(cart[i].qty) - 1;
    }
    renderCart();
  });
  $('#barcode').on('keydown', function(e){
    if(e.key === 'Enter' && !e.ctrlKey) {
      e.preventDefault();
      var bc = $(this).val();
      if(!bc) return;
      $.getJSON('<?=site_url('sale/get_item')?>', {barcode: bc}, function(res){
        if(res && res.success) {
          $('#item_id').val(res.item_id);
          $('#item_name').val(res.name);
          $('#price').val(res.price);
          $('#item_stock').val(res.stock || 0);
          addToCart();
        } else {
          beep(false);
          Swal.fire({title:'Barcode tidak ditemukan', icon:'error'});
          $('#barcode').select();
        }
      });
    }
  });
  $(document).on('click', '.select-item', function(){
    var item_id = $(this).data('item_id');
    var name = $(this).data('name');
    var bc = $(this).data('barcode');
    var price = parseInt($(this).data('price'));
    $('#barcode').val(bc);
    $('#item_id').val(item_id);
    $('#item_name').val(name);
    $('#price').val(price);
    $('#item_stock').val($(this).data('stock') || 0);
    $('#qty').val(1);
    $('#modal-item').modal('hide');
    $('#qty').focus();
  });
  $('#process_payment').on('click', function(){
    if(cart.length === 0) { Swal.fire({title:'Tidak ada item', icon:'info'}); return; }
    var autoDisc = ($('#auto_disc').length) ? (parseInt($('#auto_disc').data('raw') || 0)) : 0;
    var manDisc = DISCOUNT_ON ? (parseInt($('#discount').val() || 0)) : 0;
    var totalDisc = autoDisc + manDisc;
    var grand = parseInt($('#grand_total').data('raw') || 0);
    var cash = parseInt($('#cash').data('raw') || 0);
    if(cash < grand) {
      Swal.fire({
        title: 'Uang tunai kurang',
        html: 'Total: <b>Rp '+rupiah(grand)+'</b><br>Tunai: <b>Rp '+rupiah(cash)+'</b><br>Kurang: <b>Rp '+rupiah(grand - cash)+'</b>',
        icon: 'warning'
      });
      $('#cash').focus();
      return;
    }
    var data = {
      invoice: $('#invoice').text(),
      date: $('#date').val(),
      customer: $('#customer').val(),
      sub_total: $('#sub_total').data('raw') || 0,
      discount: totalDisc,
      grand_total: grand,
      cash: cash,
      change: $('#Change').data('raw') || 0,
      note: $('#note').val(),
      items: JSON.stringify(cart)
    };
    var url = editingSaleId ? '<?=site_url('sale/update/')?>'+editingSaleId : '<?=site_url('sale/process')?>';
    var okTitle = editingSaleId ? 'Perubahan disimpan' : 'Transaksi berhasil';
    $.ajax({
      url: url,
      method: 'POST',
      data: data,
      dataType: 'json',
      success: function(res){
        if(res && res.success) {
          Swal.fire({title:okTitle, icon:'success', timer:1500, showConfirmButton:false});
          setTimeout(function() {
            if(editingSaleId) {
              location.reload();
            } else {
              window.open('<?=site_url('sale/cetak/')?>'+res.sale_id, '_blank');
              resetCartState();
              if(res.next_invoice) { $('#invoice').text(res.next_invoice); }
            }
          }, 1000);
        } else {
          Swal.fire({title:(res && res.message ? res.message : 'Gagal simpan transaksi'), icon:'error'});
        }
      },
      error: function(){
        Swal.fire({title:'Gagal memproses', icon:'error'});
      }
    });
  });
  function resetCartState() {
    cart = [];
    $('#barcode').val('');
    $('#item_id').val('');
    $('#item_name').val('');
    $('#price').val('');
    $('#item_stock').val(0);
    $('#qty').val(1);
    $('#discount').val(0);
    $('#auto_disc').val('0').data('raw', 0);
    $('#cash').val('0').data('raw', 0);
    $('#Change').val('0').data('raw', 0).removeClass('cash-short').addClass('text-success');
    $('#note').val('');
    $('#customer').val('');
    renderCart();
    $('#barcode').focus();
  }
  $('#reset_transaction').on('click', function(){
    resetCartState();
    location.reload();
  });
  $('#cancel_payment').on('click', function(){
    if(cart.length === 0) { return; }
    Swal.fire({
      title: 'Batalkan transaksi?',
      text: 'Semua item di keranjang akan dihapus.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, batalkan',
      cancelButtonText: 'Tidak'
    }).then(function(res){
      if(res.isConfirmed) { resetCartState(); }
    });
  });
  $(document).on('click', '.quick-cash', function(){
    var val = $(this).data('cash');
    var grand = parseInt($('#grand_total').data('raw') || 0);
    if(val === 'exact') { val = grand; }
    val = parseInt(val || 0);
    $('#cash').val(val > 0 ? rupiah(val) : '0').data('raw', val);
    renderCart();
    $('#cash').focus().select();
  });
  
  var editingSaleId=null;
  var priceResults = [];
  var priceSelected = null;
  var priceTimer = null;
  function escapeHtml(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function(c){
      return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
    });
  }
  function beep(ok) {
    try {
      window.__posAudio = window.__posAudio || new (window.AudioContext || window.webkitAudioContext)();
      var ctx = window.__posAudio;
      var osc = ctx.createOscillator();
      var gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.value = ok ? 880 : 220;
      gain.gain.setValueAtTime(0.05, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.12);
      osc.connect(gain); gain.connect(ctx.destination);
      osc.start(); osc.stop(ctx.currentTime + 0.13);
    } catch(e) { /* audio tidak wajib */ }
  }
  function openPriceModal(prefill) {
    priceSelected = null;
    priceResults = [];
    $('#price_detail').hide();
    $('#price_results').empty();
    $('#price_search').val(prefill || '');
    $('#price_modal').modal('show');
    loadPriceSearch(prefill || '');
  }
  function renderPriceResults(rows) {
    priceResults = rows;
    var box = $('#price_results').empty();
    if(!rows.length) {
      box.html('<div class="text-center text-muted py-3">Barang tidak ditemukan.</div>');
      return;
    }
    rows.forEach(function(r, i) {
      var stock = (r.stock > 0) ? ('Stok: ' + r.stock) : 'Stok: -';
      box.append(
        '<div class="price-result" data-index="'+i+'">'+
          '<div><div class="name">'+escapeHtml(r.name)+'</div>'+
          '<div class="meta">'+escapeHtml(r.barcode)+' &middot; '+stock+'</div></div>'+
          '<div class="price">Rp '+rupiah(r.price)+'</div>'+
        '</div>'
      );
    });
  }
  function selectPriceItem(r) {
    priceSelected = r;
    $('#pd_name').text(r.name);
    $('#pd_meta').text(r.barcode + ' \u00b7 ' + (r.stock > 0 ? 'Stok: ' + r.stock : 'Stok: -'));
    $('#pd_price').text('Rp ' + rupiah(r.price));
    $('#pd_stock').text(r.stock > 0 ? ('Tersedia ' + r.stock + ' pcs') : 'Stok belum tercatat');
    $('#price_detail').show();
    $('#price_results .price-result').removeClass('active');
    $('#price_results .price-result').filter(function(){ return $(this).data('index') === priceResults.indexOf(r); }).addClass('active');
  }
  function loadPriceSearch(q) {
    $.getJSON('<?=site_url('sale/search_items')?>', {q: q}, function(res){
      if(res && res.success) {
        renderPriceResults(res.data || []);
      }
    });
  }
  function addPriceSelectedToCart() {
    if(!priceSelected) { return; }
    var r = priceSelected;
    var idx = cart.findIndex(function(c){ return c.item_id == r.item_id; });
    if(idx >= 0) {
      cart[idx].qty = parseInt(cart[idx].qty) + 1;
      cart[idx].stock = r.stock;
    } else {
      cart.push({item_id:r.item_id, barcode:r.barcode, name:r.name, price:r.price, stock:r.stock, qty:1, disc_val:0, disc_mode:'rp', discount:0, total:r.price});
    }
    renderCart();
    beep(true);
    $('#price_modal').modal('hide');
    toastAdded(r.name);
    $('#barcode').val('').focus();
  }
  function toastAdded(name) {
    if(window.toastr) { toastr.success(name + ' ditambahkan ke keranjang', '', {timeOut: 1500}); }
  }
  $('#price_search').on('input', function(){
    var q = $.trim($(this).val());
    clearTimeout(priceTimer);
    priceTimer = setTimeout(function(){ loadPriceSearch(q); }, 200);
  });
  $(document).on('keydown', function(e){
    if(!$('#price_modal').hasClass('show')) { return; }
    if($(e.target).is('button, a, input[type=submit]')) { return; }
    if(e.key === 'Enter') {
      e.preventDefault();
      if(!$('#price_detail').is(':visible')) {
        if(priceResults.length) { selectPriceItem(priceResults[0]); }
      } else {
        addPriceSelectedToCart();
      }
    } else if(e.key === 'ArrowDown' && priceResults.length) {
      e.preventDefault();
      var cur = priceSelected ? priceResults.indexOf(priceSelected) : -1;
      selectPriceItem(priceResults[Math.min(cur + 1, priceResults.length - 1)]);
      $('#price_search').focus();
    } else if(e.key === 'ArrowUp' && priceResults.length) {
      e.preventDefault();
      var cur2 = priceSelected ? priceResults.indexOf(priceSelected) : 0;
      selectPriceItem(priceResults[Math.max(cur2 - 1, 0)]);
      $('#price_search').focus();
    }
  });
  $('#price_modal').on('shown.bs.modal', function(){
    $('#price_search').focus().select();
  });
  $(document).on('click', '#price_results .price-result', function(){
    var i = parseInt($(this).data('index'));
    if(priceResults[i]) { selectPriceItem(priceResults[i]); $('#price_search').focus(); }
  });
  $(document).on('click', '#pd_add', addPriceSelectedToCart);
  function doCheckPrice() {
    openPriceModal($.trim($('#barcode').val()));
  }
  $(document).on('click', '#check_price', doCheckPrice);
  $('#barcode').on('keydown', function(e){ if(e.key === 'Enter' && e.ctrlKey){ e.preventDefault(); doCheckPrice(); }});

  /* ===== Tahan / parkir transaksi ===== */
  var HOLD_KEY = 'mypos_held_v1';
  function getHolds() {
    try { return JSON.parse(localStorage.getItem(HOLD_KEY) || '[]') || []; }
    catch(e) { return []; }
  }
  function setHolds(list) {
    try { localStorage.setItem(HOLD_KEY, JSON.stringify(list)); }
    catch(e) { Swal.fire({title:'Gagal menyimpan antrian', text:'Penyimpanan browser penuh.', icon:'error'}); }
    updateHoldBadge();
  }
  function updateHoldBadge() { $('#hold_badge').text(getHolds().length); }
  function renderHolds() {
    var list = getHolds();
    var box = $('#hold_list').empty();
    $('#hold_empty').toggle(list.length === 0);
    list.forEach(function(h) {
      var when = h.savedAt ? new Date(h.savedAt).toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}) : '';
      box.append(
        '<div class="hold-item">'+
          '<div><div class="font-weight-bold">'+escapeHtml(h.label)+'</div>'+
          '<div class="text-muted small">'+h.cart.length+' item &middot; Rp '+rupiah(h.total)+' &middot; '+when+'</div></div>'+
          '<div class="d-flex" style="gap:.35rem">'+
            '<button type="button" class="btn btn-primary btn-sm resume-hold" data-id="'+h.id+'"><i class="fa fa-play"></i> Lanjut</button>'+
            '<button type="button" class="btn btn-outline-danger btn-sm delete-hold" data-id="'+h.id+'" title="Hapus"><i class="fa fa-trash"></i></button>'+
          '</div>'+
        '</div>'
      );
    });
  }
  function holdCart() {
    if(cart.length === 0) { Swal.fire({title:'Keranjang kosong', icon:'info', timer:1200, showConfirmButton:false}); return; }
    var list = getHolds();
    var label = $.trim($('#customer').val()) || ('Bon #' + (list.length + 1));
    list.unshift({
      id: Date.now(),
      label: label,
      customer: $('#customer').val(),
      note: $('#note').val(),
      date: $('#date').val(),
      cart: JSON.parse(JSON.stringify(cart)),
      total: parseInt($('#grand_total').data('raw') || 0),
      savedAt: new Date().toISOString()
    });
    setHolds(list);
    resetCartState();
    Swal.fire({title:'Transaksi ditahan', text:label, icon:'success', timer:1300, showConfirmButton:false});
  }
  function resumeHold(id) {
    var list = getHolds();
    var hold = null;
    for(var i = 0; i < list.length; i++) { if(String(list[i].id) === String(id)) { hold = list[i]; break; } }
    if(!hold) { return; }
    function apply() {
      cart = hold.cart || [];
      $('#customer').val(hold.customer || '');
      $('#note').val(hold.note || '');
      if(hold.date) { $('#date').val(hold.date); }
      renderCart();
      setHolds(getHolds().filter(function(h){ return String(h.id) !== String(id); }));
      renderHolds();
      $('#hold_modal').modal('hide');
      $('#barcode').focus();
    }
    if(cart.length) {
      Swal.fire({
        title:'Ganti transaksi aktif?',
        text:'Keranjang saat ini akan diganti dengan transaksi ditahan.',
        icon:'warning', showCancelButton:true, confirmButtonText:'Ya, lanjutkan', cancelButtonText:'Tidak'
      }).then(function(r){ if(r.isConfirmed) { apply(); } });
    } else {
      apply();
    }
  }
  function deleteHold(id, label) {
    Swal.fire({
      title:'Hapus transaksi ditahan?', text:label || '', icon:'warning',
      showCancelButton:true, confirmButtonText:'Ya, hapus', cancelButtonText:'Tidak'
    }).then(function(r){
      if(r.isConfirmed) {
        setHolds(getHolds().filter(function(h){ return String(h.id) !== String(id); }));
        renderHolds();
      }
    });
  }
  $('#hold_transaction').on('click', holdCart);
  $('#hold_modal').on('shown.bs.modal', renderHolds);
  $(document).on('click', '.resume-hold', function(){ resumeHold($(this).data('id')); });
  $(document).on('click', '.delete-hold', function(){ deleteHold($(this).data('id'), $(this).closest('.hold-item').find('.font-weight-bold').text()); });

  /* ===== Pintasan keyboard ===== */
  $(document).on('keydown', function(e){
    var k = e.key;
    if(k === 'Escape') {
      if($('.modal.show').length) { $('.modal.show').modal('hide'); }
      else { $('#barcode').focus(); }
      return;
    }
    if(e.ctrlKey || e.altKey || e.metaKey) { return; }
    if(k === 'F1') { e.preventDefault(); $('#help_modal').modal('show'); return; }
    var modalOpen = $('.modal.show').length > 0;
    if(k === 'F2') { e.preventDefault(); if(!modalOpen) { $('#modal-item').modal('show'); } return; }
    if(k === 'F3') { e.preventDefault(); openPriceModal($.trim($('#barcode').val())); return; }
    if(modalOpen) { return; }
    if(k === 'F4') { e.preventDefault(); $('#qty').focus().select(); }
    else if(k === 'F6') { e.preventDefault(); $('#cash').focus().select(); }
    else if(k === 'F8') { e.preventDefault(); holdCart(); }
    else if(k === 'F9') { e.preventDefault(); $('#process_payment').trigger('click'); }
  });
  var historyDT=null;
  function loadHistory(){
    if(historyDT){ historyDT.ajax.reload(); return; }
    historyDT=$('#history_table').DataTable({
      paging:true,lengthChange:true,searching:true,ordering:true,info:true,autoWidth:false,responsive:true,order:[[0,'desc']],
      ajax:{url:'<?=site_url('sale/get_recent_sales')?>',dataSrc:'data'},
      columns:[
        {data:'date'},
        {data:'invoice'},
        {data:'user_name'},
        {data:'final_price',render:function(d){return 'Rp '+rupiah(d);}},
        {data:'sale_id',render:function(d,type,row){
          var invoiceUrl='<?=site_url('sale/invoice/')?>'+d;
          return '<button type="button" class="btn btn-sm btn-info btn-history-detail mr-1" data-url="'+invoiceUrl+'"><i class="fa fa-eye"></i> Lihat</button>'+
                 '<button type="button" class="btn btn-sm btn-warning btn-history-edit" data-id="'+d+'" data-invoice="'+row.invoice+'"><i class="fa fa-edit"></i> Edit</button>';
        }}
      ]
    });
  }
  $('#btn_history').on('click',function(){ setTimeout(loadHistory,200); });
  $('#history_modal').on('shown.bs.modal',function(){ if(historyDT) historyDT.columns.adjust().responsive.recalc(); });
  $(document).on('click','.btn-history-detail',function(){
    $('#detail_frame').attr('src',$(this).data('url'));
    $('#detail_modal').modal('show');
  });
  $(document).on('click','.btn-history-edit',function(){
    var sid=$(this).data('id');
    $.getJSON('<?=site_url('sale/get_sale_json/')?>'+sid,function(res){
      if(!res || !res.success){ Swal.fire({title:res.message||'Gagal load',icon:'error'}); return; }
      cart=[];
      res.details.forEach(function(d){
        cart.push({item_id:parseInt(d.item_id),barcode:d.barcode,name:d.item_name,price:parseInt(d.price),stock:parseInt(d.stock)||0,qty:parseInt(d.qty),disc_val:parseInt(d.discount)||0,disc_mode:'rp',discount:parseInt(d.discount)||0,total:parseInt(d.total)});
      });
      $('#date').val(res.header.date);
      $('#note').val(res.header.note);
      $('#discount').val(res.header.discount||0);
      $('#cash').val(res.header.cash?rupiah(res.header.cash):'0').data('raw',parseInt(res.header.cash||0));
      editingSaleId=sid;
      renderCart();
      $('#history_modal').modal('hide');
      $('#process_payment').html('<i class="fa fa-save"></i> Simpan Perubahan ('+res.header.invoice+')').removeClass('btn-success').addClass('btn-warning');
      if(!$('#cancel_edit').length){ $('#process_payment').after('<button id="cancel_edit" class="btn btn-secondary btn-block btn-rounded mt-2"><i class="fa fa-times"></i> Batal Edit</button>'); }
      Swal.fire({title:'Mode Edit', html:'Invoice <b>'+res.header.invoice+'</b><br>Ubah barang/qty lalu klik <b>Simpan Perubahan</b>', icon:'info'});
      $('html,body').animate({scrollTop:0},400);
    }).fail(function(){ Swal.fire({title:'Gagal ambil detail',icon:'error'}); });
  });
  $(document).on('click','#cancel_edit',function(){
    editingSaleId=null; cart=[]; renderCart(); $('#process_payment').html('<i class="fa fa-paper-plane"></i> Proses Bayar').removeClass('btn-warning').addClass('btn-success'); $(this).remove(); $('#discount').val(0); $('#cash').val('0').data('raw',0); $('#Change').val('0').data('raw',0);
  });
</script>