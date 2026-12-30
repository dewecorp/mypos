  <!-- Main content -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2 align-items-center">
          <div class="col-sm-6">
            <h1>Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right mb-0">
              <li class="breadcrumb-item active">Ringkasan</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?=$this->fungsi->count_item()?></h3>
                <p>Jumlah Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-list"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?=number_format($today_income, 0, ",", ".")?></h3>
                <p>Pendapatan Hari Ini</p>
              </div>
              <div class="icon">
                <i class="fas fa-money-bill-wave"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?=number_format($month_income, 0, ",", ".")?></h3>
                <p>Pendapatan Bulan Ini</p>
              </div>
              <div class="icon">
                <i class="fas fa-calendar-alt"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-teal">
              <div class="inner">
                <h3><?=number_format($total_income, 0, ",", ".")?></h3>
                <p>Total Pendapatan</p>
              </div>
              <div class="icon">
                <i class="fas fa-chart-line"></i>
              </div>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Grafik Penjualan (30 hari)</h3>
              </div>
              <div class="card-body">
                <canvas id="salesChart" style="height:300px;"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Aktivitas Pengguna (24 jam)</h3>
              </div>
              <div class="card-body">
                <div style="max-height: 420px; overflow-y: auto;">
                <div class="timeline timeline-inverse">
                  <?php $lastDate = null; foreach($activities as $act) { $curDate = format_tz($act->created_at, 'Asia/Jakarta', 'Y-m-d'); if ($curDate !== $lastDate) { ?>
                  <div class="time-label">
                    <span class="bg-primary"><?=date('d M Y', strtotime($curDate))?></span>
                  </div>
                  <?php $lastDate = $curDate; } ?>
                  <div>
                    <?php
                    $icon = 'fa-star';
                    $bg = 'bg-gray';
                    switch($act->type) {
                        case 'login': $icon = 'fa-sign-in-alt'; $bg = 'bg-success'; break;
                        case 'logout': $icon = 'fa-sign-out-alt'; $bg = 'bg-secondary'; break;
                        case 'create': 
                            $icon = 'fa-plus'; 
                            $bg = 'bg-primary';
                            if($act->entity == 'sale') { $icon = 'fa-shopping-cart'; $bg = 'bg-info'; }
                            break;
                        case 'update': $icon = 'fa-edit'; $bg = 'bg-warning'; break;
                        case 'delete': $icon = 'fa-trash'; $bg = 'bg-danger'; break;
                    }
                    ?>
                    <i class="fas <?=$icon?> <?=$bg?>"></i>
                    <div class="timeline-item">
                      <span class="time"><i class="far fa-clock"></i> <?=format_tz($act->created_at, 'Asia/Jakarta', 'Y-m-d H:i:s')?> (<?=time_ago($act->created_at)?>)</span>
                      <h3 class="timeline-header"><a href="#"><?=$act->user_name ?: 'System'?></a> <?=$act->type?> <?=$act->entity?></h3>
                      <?php if(!empty($act->message)) { ?>
                      <div class="timeline-body"><?=$act->message?></div>
                      <?php } ?>
                    </div>
                  </div>
                  <?php } ?>
                  <?php if(empty($activities)) { ?>
                  <div class="text-center text-muted py-4">Belum ada aktivitas.</div>
                  <?php } ?>
                </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <script>
          window.addEventListener('load', function(){
            if (window.Chart) {
              var ctx = document.getElementById('salesChart').getContext('2d');
              var labels = <?=json_encode($chart_labels)?>;
              var values = <?=json_encode($chart_values)?>;
              var optionsV2 = {
                responsive: true,
                maintainAspectRatio: false,
                scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
              };
              var optionsV3 = {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } }
              };
              var opts = (Chart.register ? optionsV3 : optionsV2);
              new Chart(ctx, {
                type: 'line',
                data: {
                  labels: labels,
                  datasets: [{
                    label: 'Pendapatan',
                    data: values,
                    borderColor: 'rgba(13,148,136,1)',
                    backgroundColor: 'rgba(13,148,136,0.12)',
                    borderWidth: 2,
                    pointRadius: 2,
                    pointBackgroundColor: 'rgba(13,148,136,1)',
                    fill: true
                  }]
                },
                options: opts
              });
            }
          });
        </script>
      </section>
      <!-- /.content -->
