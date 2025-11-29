<?php
require_once 'functions.php';
requireLogin();
$a = getAssessment((int)$_GET['id']);
if(!$a) die('Tidak ditemukan');
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Penilaian - KreditApp</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="assets/css/custom.css" rel="stylesheet">

<style>
.details-box dt {
    color: #6c757d;
    font-size: 14px;
}
.details-box dd {
    font-size: 15px;
    font-weight: 500;
}
.section-title {
    background: #f8f9fa;
    padding: 10px 14px;
    border-radius: 6px;
    font-weight: bold;
}
</style>

</head>
<body>

<?php include 'navbar_simple.php' ?>

<div class="container py-4" style="max-width:850px;">

<div class="card shadow-sm border-0 rounded-3 p-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold text-primary">Detail Penilaian Kredit</h5>
    <span class="badge 
        <?php echo ($a['decision'] === 'Layak') ? 'bg-success' : 'bg-danger'; ?>
        px-3 py-2">
        <?php echo $a['decision'] ?>
    </span>
</div>

<hr>

<div class="details-box">
<dl class="row mb-2">
    <dt class="col-sm-4">Nomor Penilaian</dt>
    <dd class="col-sm-8">#<?php echo $a['id'] ?></dd>

    <dt class="col-sm-4">Nama Nasabah</dt>
    <dd class="col-sm-8"><?php echo htmlspecialchars($a['full_name']) ?></dd>
</dl>

<!-- Financial Section -->
<p class="section-title mt-3">Detail Keuangan</p>
<dl class="row">
    <dt class="col-sm-4">Pendapatan</dt>
    <dd class="col-sm-8">Rp <?php echo number_format($a['income'], 0, ',', '.') ?></dd>

    <dt class="col-sm-4">Jumlah Pinjaman</dt>
    <dd class="col-sm-8 text-danger fw-bold">
        Rp <?php echo number_format($a['loan_amount'], 0, ',', '.') ?>
    </dd>

    <dt class="col-sm-4">Tenor</dt>
    <dd class="col-sm-8"><?php echo $a['loan_tenor'] ?> bulan</dd>
</dl>

<!-- Score Section -->
<p class="section-title mt-3">Hasil Penilaian</p>
<dl class="row">
    <dt class="col-sm-4">Skor Penilaian</dt>
    <dd class="col-sm-8">
        <span class="badge bg-primary px-3 py-2">
            <?php echo $a['score'] ?>
        </span>
    </dd>

    <dt class="col-sm-4">Catatan</dt>
    <dd class="col-sm-8">
        <?php echo nl2br(htmlspecialchars($a['note'])) ?: '-' ?>
    </dd>
</dl>
</div>

<hr>

<div class="d-flex gap-2 justify-content-end">
    <a href="assessment_form.php?id=<?php echo $a['id'] ?>" class="btn btn-primary">
        <i class="fa fa-edit"></i> Edit
    </a>
    <a href="assessments.php" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
