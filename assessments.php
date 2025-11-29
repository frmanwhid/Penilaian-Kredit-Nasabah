<?php
require_once 'functions.php';
requireLogin();
$assessments = getAssessments();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Penilaian - KreditApp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="assets/css/custom.css" rel="stylesheet">

<style>
.table-hover tbody tr:hover {
    background-color: #f6f9ff;
}
.action-btn {
    border: none;
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 12px;
}
</style>

</head>
<body>

<?php include 'navbar_simple.php' ?>

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-primary">Daftar Penilaian Kredit</h4>
    <a href="assessment_form.php" class="btn btn-primary shadow-sm">
        <i class="fa fa-plus"></i> Buat Penilaian
    </a>
</div>

<div class="card shadow-sm border-0 rounded-3">
<div class="table-responsive">

<table class="table table-striped table-hover mb-0 align-middle">
<thead class="bg-light text-center fw-semibold">
<tr>
    <th style="width:60px;">ID</th>
    <th>Nama Nasabah</th>
    <th style="width:160px;">Jumlah Pinjaman</th>
    <th style="width:100px;">Tenor</th>
    <th style="width:80px;">Skor</th>
    <th style="width:120px;">Keputusan</th>
    <th style="width:100px;">Aksi</th>
</tr>
</thead>

<tbody>
<?php foreach($assessments as $a): ?>
<tr>
    <td class="text-center"><?php echo $a['id'] ?></td>
    <td><?php echo htmlspecialchars($a['full_name']) ?></td>

    <td class="text-end fw-semibold">
        <?php echo formatRupiah($a['loan_amount']); ?>
    </td>

    <td class="text-center"><?php echo $a['loan_tenor'] ?> bln</td>

    <td class="text-center">
        <span class="badge bg-primary"><?php echo $a['score'] ?></span>
    </td>

    <td class="text-center">
    <?php if ($a['decision'] === 'Layak') : ?>
        <span class="badge bg-success px-3 py-2">Layak</span>
    <?php else : ?>
        <span class="badge bg-danger px-3 py-2">Tidak Layak</span>
    <?php endif; ?>
    </td>

    <td class="text-center">
        <a href="assessment_view.php?id=<?php echo $a['id'] ?>"
           class="btn btn-sm btn-outline-primary action-btn"
           title="Lihat Detail">
           <i class="fa fa-eye"></i>
        </a>
    </td>

</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
