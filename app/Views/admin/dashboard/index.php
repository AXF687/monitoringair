<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4 text-center">💧 Dashboard Monitoring Air</h1>
            <ol class="breadcrumb mb-4 justify-content-center">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>

            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card shadow border-left-primary h-100 py-2">
                                <div class="card-body">
                                    <i class="fas fa-water fa-2x text-primary"></i>
                                    <h4 id="summaryKetinggian" class="mt-2">- cm</h4>
                                    <p class="mb-0 text-muted">Level Air</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card shadow border-left-success h-100 py-2">
                                <div class="card-body">
                                    <i class="fas fa-tint fa-2x text-success"></i>
                                    <h4 id="summaryTds" class="mt-2">- ppm</h4>
                                    <p class="mb-0 text-muted">Kekeruhan (<span id="summaryTdsStatus">-</span>)</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card shadow border-left-warning h-100 py-2">
                                <div class="card-body">
                                    <i class="fas fa-power-off fa-2x text-warning"></i>
                                    <h4 id="summaryRelay" class="mt-2">-</h4>
                                    <p class="mb-0 text-muted">Mode: <span id="summaryMode">-</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card shadow border-left-info h-100 py-2">
                                <div class="card-body">
                                    <i class="fas fa-clock fa-2x text-info"></i>
                                    <h5 id="summaryUpdate" class="mt-2">-</h5>
                                    <p class="mb-0 text-muted">Update terakhir</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Fetch data
function loadDashboard() {
    $.ajax({
        url: "<?= base_url('air'); ?>",
        type: "GET",
        dataType: "json",
        success: function(dataAir) {
            if (Array.isArray(dataAir) && dataAir.length > 0) {
                let latest = dataAir[0];
                
                // Update summary
                $("#summaryKetinggian").text(latest.ketinggian + " cm ("+ latest.persentase +"%)");
                $("#summaryTds").text(latest.tds + " ppm");

                let statusTds = latest.tds < 300 ? "✅ Bersih" : (latest.tds <= 500 ? "⚠️ Layak" : "❌ Keruh");
                $("#summaryTdsStatus").text(statusTds);

                $("#summaryRelay").text(latest.status_relay == 1 ? "ON" : "OFF");
                $("#summaryMode").text(latest.manual_control == 1 ? "Manual" : "Otomatis");
                $("#summaryUpdate").text(latest.updated_at);
            }
        }
    });
}

setInterval(loadDashboard, 3000);
loadDashboard();
</script>

<?= $this->endSection(); ?>