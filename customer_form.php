<?php
include 'functions.php'; // <<< WAJIB ADA DAN PATH HARUS BENAR

// Jika ada parameter id, berarti Edit → ambil data dari database
if (isset($_GET['id'])) {
    $data = getCustomer($_GET['id']);
} else {
    $data = [
        'id' => '',
        'full_name' => '',
        'nik' => '',
        'phone' => '',
        'address' => '',
        'income' => ''
    ];
}

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = saveCustomer($_POST);
    header('Location: customers.php');
    exit;
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Nasabah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/custom.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar_simple.php' ?>

<div class="container py-4" style="max-width:820px;">
<div class="card shadow-sm p-3">
<h5 class="mb-3"><?php echo ($data['id'] ? 'Edit' : 'Tambah') ?> Nasabah</h5>
<form method="post">
<input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">

<div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input class="form-control" name="full_name" required value="<?php echo htmlspecialchars($data['full_name']); ?>">
</div>

<div class="mb-3 row">
<div class="col-md-6">
<label class="form-label">NIK</label>
<input class="form-control" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>">
</div>
<div class="col-md-6">
<label class="form-label">Telepon</label>
<input class="form-control" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>">
</div>
</div>

<div class="mb-3">
<label class="form-label">Alamat</label>
<textarea class="form-control" name="address"><?php echo htmlspecialchars($data['address']); ?></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Pendapatan (per bulan)</label>
    <div class="input-group">
        <span class="input-group-text">Rp</span>
        <input type="number" class="form-control" name="income"
            min="0"
            step="1000"
            placeholder="contoh: 5000000"
            value="<?php echo htmlspecialchars($data['income']); ?>">
    </div>
    <small class="text-muted">Masukkan angka dalam Rupiah tanpa titik/koma</small>
</div>


<div class="d-flex gap-2">
<button class="btn btn-primary">Simpan</button>
<a href="customers.php" class="btn btn-outline-secondary">Batal</a>
</div>

</form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
