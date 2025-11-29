<?php
require_once 'functions.php';
requireLogin();
$assessments = getAssessments();
$customers = getCustomers();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - KreditApp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="assets/css/custom.css" rel="stylesheet">

<style>
    body {
        background-color: #f4f6f9;
    }
    .stat-card {
        border-radius: 12px;
        transition: .3s;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15);
    }
    .chart-box {
        min-height: 280px;
    }
</style>
</head>
<body>

<?php include 'navbar_simple.php' ?>

<div class="container py-4">

<h4 class="fw-semibold mb-4">Dashboard</h4>

<div class="row g-3">

    <div class="col-md-6">
        <div class="stat-card bg-primary text-white p-3 shadow-sm">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="small">Jumlah Nasabah</div>
                    <div class="h3 fw-bold"><?php echo count($customers) ?></div>
                </div>
                <i class="fa fa-users fa-2x opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card bg-success text-white p-3 shadow-sm">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="small">Total Penilaian</div>
                    <div class="h3 fw-bold"><?php echo count($assessments) ?></div>
                </div>
                <i class="fa fa-file-circle-check fa-2x opacity-75"></i>
            </div>
        </div>
    </div>

</div>



<div class="row mt-4 g-3">

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Grafik Skor Kredit Nasabah</h6>
                <canvas id="creditChart" class="chart-box"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Penilaian Terbaru</div>
            <ul class="list-group list-group-flush">
            <?php foreach(array_slice($assessments,0,5) as $a): ?>
                <li class="list-group-item">
                    <div class="fw-semibold"><?php echo htmlspecialchars($a['full_name']) ?></div>
                    <div class="small text-muted">
                        Skor: <?php echo $a['score'] ?> — <?php echo $a['decision'] ?>
                    </div>
                    <a href="assessment_view.php?id=<?php echo $a['id'] ?>" class="btn btn-sm btn-outline-primary mt-1">Lihat</a>
                </li>
            <?php endforeach; ?>
            </ul>
        </div>
    </div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('creditChart').getContext('2d');
var dataScore = <?php echo json_encode(array_column($assessments,'score')) ?>;
var dataNames = <?php echo json_encode(array_column($assessments,'full_name')) ?>;

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: dataNames,
        datasets: [{
            label:'Skor Kredit',
            data: dataScore,
            borderWidth:1
        }]
    },
});
</script>

</body>
</html>
