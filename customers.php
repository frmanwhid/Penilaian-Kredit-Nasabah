<?php
require_once 'functions.php';
requireLogin();
$q = $_GET['q'] ?? '';
$customers = getCustomers($q);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nasabah - KreditApp</title>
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
    <h4 class="fw-bold text-primary">Daftar Nasabah</h4>
    <a href="customer_form.php" class="btn btn-primary shadow-sm">
        <i class="fa fa-plus"></i> Tambah Nasabah
    </a>
</div>

<form class="mb-4" method="get">
    <div class="input-group">
        <input class="form-control" placeholder="Cari nama atau NIK" name="q" value="<?php echo htmlspecialchars($q) ?>">
        <button class="btn btn-outline-primary">Cari</button>
    </div>
</form>

<div class="card shadow-sm border-0 rounded-3">
<div class="table-responsive">
<table class="table table-striped table-hover mb-0 align-middle">
<thead class="bg-light text-center">
<tr>
    <th style="width:50px;">No</th>
    <th>Nama</th>
    <th style="width:150px;">NIK</th>
    <th style="width:150px;">Telepon</th>
    <th>Pendapatan</th>
    <th style="width:140px;">Aksi</th>
</tr>
</thead>
<tbody>

<?php $no=1; foreach($customers as $c): ?>
<tr>
<td class="text-center"><?php echo $no++ ?></td>
<td><?php echo htmlspecialchars($c['full_name']) ?></td>
<td class="text-center"><?php echo htmlspecialchars($c['nik']) ?></td>
<td class="text-center"><?php echo htmlspecialchars($c['phone']) ?></td>
<td class="fw-semibold text-center">Rp <?php echo number_format($c['income'],0,',','.') ?></td>
<td class="text-center">

    <!-- Edit -->
    <a href="customer_form.php?id=<?php echo $c['id'] ?>"
       class="btn btn-sm btn-outline-primary action-btn"
       title="Edit Data">
       <i class="fa fa-edit"></i>
    </a>

    <!-- Delete -->
    <a href="customer_form.php?delete=<?php echo $c['id'] ?>"
       class="btn btn-sm btn-outline-danger action-btn"
       onclick="return confirm('Hapus nasabah ini?')"
       title="Hapus Data">
       <i class="fa fa-trash"></i>
    </a>

    <!-- Assessment -->
    <a href="assessment_form.php?customer_id=<?php echo $c['id'] ?>"
       class="btn btn-sm btn-success action-btn"
       title="Buat Penilaian">
       <i class="fa fa-check-circle"></i>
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
