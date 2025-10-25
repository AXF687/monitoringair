<?= $this->extend('admin/layout/template'); ?>

<?= $this->section('content'); ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Monitoring Level & Kekeruhan Air Dalam Tangki Tandon Air</h1>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Dashboard</a></li>
            <li class="breadcrumb-item active">Ketinggian Air</li>
        </ol>

        <!-- Info ukuran tandon -->
        <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-info text-center custom-alert">
                    <strong>📏 Ukuran Tandon :</strong> 37 cm
                </div>
            </div>
        </div>

        <!-- Kontrol Pompa -->
        <div class="col-lg-12">
            <div class="card shadow card-custom text-center">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-power-off"></i> Kontrol Pompa Air</h5>
                    <button id="relayToggle" class="btn btn-secondary">
                        <i class="fas fa-power-off"></i> <span id="relayText">-</span>
                    </button>
                    <button id="toggleManual" class="btn btn-warning">
                        <i class="fas fa-exchange-alt"></i> Mode: <span id="modeText">-</span>
                    </button>
                    <p class="mt-2 text-muted" id="relayStatus">Status: -</p>
                </div>
            </div>
        </div>

        <!-- Grafik & Tabel -->
        <div class="row mt-3">
            <!-- Grafik Ketinggian Air -->
            <div class="col-lg-6">
                <div class="card shadow card-custom">
                    <div class="card-body">
                        <h5 class="card-title text-center"><i class="fas fa-chart-line"></i> Grafik Ketinggian Air</h5>
                        <canvas id="chartAir"></canvas>
                    </div>
                </div>
            </div>

            <!-- Tabel Ketinggian Air -->
            <div class="col-lg-6">
                <div class="card shadow card-custom">
                    <div class="card-body">
                        <h5 class="card-title text-center"><i class="fas fa-water"></i> Data Ketinggian Air</h5>
                        <p class="text-muted text-center">Ukuran tandon: <strong>20 cm</strong></p>
                        <table class="table table-striped table-hover custom-table">
                            <tbody id="dataTabel"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik & Tabel TDS -->
        <div class="row mt-3">
            <div class="col-lg-6">
                <div class="card shadow card-custom">
                    <div class="card-body">
                        <h5 class="card-title text-center"><i class="fas fa-tint"></i> Grafik Kekeruhan (TDS)</h5>
                        <canvas id="chartTds"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow card-custom">
                    <div class="card-body">
                        <h5 class="card-title text-center"><i class="fas fa-flask"></i> Data Kekeruhan (TDS)</h5>
                        <p class="text-muted text-center">
                            <strong>Kategori:</strong> <br>
                            ✅ <b>Bersih:</b> &lt; 300 ppm |
                            ⚠️ <b>Layak:</b> 300–500 ppm |
                            ❌ <b>Keruh:</b> &gt; 500 ppm
                        </p>
                        <table class="table table-striped table-hover custom-table">
                            <tbody id="dataTabelTds"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// === Grafik Ketinggian ===
let ctx = document.getElementById("chartAir").getContext("2d");
let lineChart = new Chart(ctx, {
    type: "line",
    data: { labels: [], datasets: [{
        label: "Ketinggian Air (cm)",
        data: [],
        borderColor: "#a55eea",
        backgroundColor: "rgba(165, 94, 234, 0.2)",
        borderWidth: 2,
        fill: true
    }]},
    options: { scales: { y: { beginAtZero: true } } }
});

// === Grafik TDS ===
let ctxTds = document.getElementById("chartTds").getContext("2d");
let lineChartTds = new Chart(ctxTds, {
    type: "line",
    data: { labels: [], datasets: [{
        label: "TDS (ppm)",
        data: [],
        borderColor: "#20bf6b",
        backgroundColor: "rgba(32,191,107,0.2)",
        borderWidth: 2,
        fill: true
    }]},
    options: { scales: { y: { beginAtZero: true } } }
});

// === Ambil Data dari Server ===
function tampilGrafik() {
    $.ajax({
        type: 'GET',
        url: '<?= base_url('air'); ?>',
        dataType: 'json',
        success: function(dataAir) {
            if (Array.isArray(dataAir) && dataAir.length > 0) {
                let labelWaktu = [], dataKetinggian = [], dataTds = [];
                let tableContent = "", tableContentTds = "";

                dataAir.slice(0, 5).forEach((item) => {
                    labelWaktu.unshift(item.updated_at);
                    dataKetinggian.unshift(item.ketinggian);
                    dataTds.unshift(item.tds);

                    tableContent += `<tr>
                        <th>${item.updated_at}</th>
                        <td>${item.ketinggian} cm</td>
                        <td>${item.persentase} %</td>
                    </tr>`;

                    // Tentukan kategori TDS
                    let kategori = "";
                    if (item.tds < 300) kategori = "✅ Bersih";
                    else if (item.tds <= 500) kategori = "⚠️ Layak";
                    else kategori = "❌ Keruh";

                    tableContentTds += `<tr>
                        <th>${item.updated_at}</th>
                        <td>${item.tds} ppm</td>
                        <td>${kategori}</td>
                    </tr>`;
                });

                $("#dataTabel").html(tableContent);
                $("#dataTabelTds").html(tableContentTds);

                updateChart(lineChart, dataKetinggian, labelWaktu);
                updateChart(lineChartTds, dataTds, labelWaktu);
            }
        }
    });
}

// Update Chart Function
function updateChart(chart, dataCm, labels) {
    chart.data.labels = labels;
    chart.data.datasets[0].data = dataCm;
    chart.update();
}

setInterval(tampilGrafik, 2000);
tampilGrafik();

// === Kontrol Pompa ===
setInterval(cekStatusPompa, 1000);

function kontrolRelayToggle() {
    $.ajax({
        type: 'GET',
        url: '<?= base_url("air"); ?>',
        dataType: 'json',
        success: function(dataAir) {
            if (Array.isArray(dataAir) && dataAir.length > 0) {
                let latestData = dataAir[0];
                let modeManual = latestData.manual_control;
                let currentStatus = latestData.status_relay;

                if (modeManual == 1) {
                    let newStatus = currentStatus == 1 ? 0 : 1;
                    $.ajax({
                        type: 'GET',
                        url: '<?= base_url("set-relay"); ?>',
                        data: { status: newStatus },
                        dataType: 'json',
                        success: function(response) {
                            updateRelayStatus(response.status_relay);
                        }
                    });
                } else {
                    updateRelayStatus(currentStatus);
                }
            }
        }
    });
}

function updateRelayStatus(status) {
    let statusText = status == 1 ? "ON" : "OFF";
    $("#relayStatus").text("Status: " + statusText);
    $("#relayText").text(statusText);
    $("#relayToggle")
        .removeClass("btn-success btn-danger")
        .addClass(status == 1 ? "btn-success" : "btn-danger");
}

$("#relayToggle").click(kontrolRelayToggle);

function cekStatusPompa() {
    $.ajax({
        type: 'GET',
        url: '<?= base_url("air"); ?>',
        dataType: 'json',
        success: function(dataAir) {
            if (Array.isArray(dataAir) && dataAir.length > 0) {
                let latestData = dataAir[0];
                let modeManual = latestData.manual_control;
                let statusRelay = latestData.status_relay;

                if (modeManual == 1) {
                    $("#modeText").text("Manual");
                    $("#toggleManual").removeClass("btn-success").addClass("btn-warning");
                    $("#relayToggle").prop("disabled", false);
                } else {
                    $("#modeText").text("Otomatis");
                    $("#toggleManual").removeClass("btn-warning").addClass("btn-success");
                    $("#relayToggle").prop("disabled", true);
                }

                updateRelayStatus(statusRelay);
            }
        }
    });
}

function toggleManualMode() {
    let currentMode = $("#modeText").text();
    let newMode = (currentMode === "Otomatis") ? 1 : 0;

    $.ajax({
        type: 'GET',
        url: '<?= base_url("toggle-manual"); ?>',
        data: { mode: newMode },
        dataType: 'json',
        success: function() { setTimeout(cekStatusPompa, 300); }
    });
}

$("#toggleManual").click(toggleManualMode);
cekStatusPompa();

</script>

<?= $this->endSection(); ?>