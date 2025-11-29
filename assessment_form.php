<?php
require_once 'functions.php';
requireLogin();
$customers = getCustomers();
$selected = null;
if(!empty($_GET['customer_id'])){
    $selected = getCustomer((int)$_GET['customer_id']);
}

$assessment = [
    'id'=>null,'customer_id'=>'','loan_amount'=>0,'loan_tenor'=>12,
    'purpose'=>'','score'=>0,'decision'=>'Pending','note'=>''
];

if(!empty($_GET['id'])){
    $a = getAssessment((int)$_GET['id']);
    if($a) $assessment = $a;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $income = getCustomer((int)$_POST['customer_id'])['income'];
    $score = calculateScore($income, (float)$_POST['loan_amount'], (int)$_POST['loan_tenor']);

    $decision = 'Tidak Layak';
    if($score >= 70) $decision = 'Layak';
    else if($score >= 50) $decision = 'Dipertimbangkan';

    $data = [
        'id'=>$_POST['id']??null,
        'customer_id'=>$_POST['customer_id'],
        'loan_amount'=>$_POST['loan_amount'],
        'loan_tenor'=>$_POST['loan_tenor'],
        'purpose'=>$_POST['purpose'],
        'score'=>$score,
        'decision'=>$decision,
        'note'=>$_POST['note']
    ];

    $id = saveAssessment($data);
    header('Location: assessment_view.php?id=' . $id);
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buat Penilaian - KreditApp</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="assets/css/custom.css" rel="stylesheet">

<style>
.section-title {
    background: #eef2ff;
    padding: 10px 14px;
    border-radius: 6px;
    font-weight: 600;
    color: #3b4cca;
}
</style>

</head>
<body>

<?php include 'navbar_simple.php' ?>

<div class="container py-4" style="max-width:850px;">

<div class="card border-0 shadow-sm rounded-3 p-4">

<h5 class="fw-bold text-primary mb-3">
    <i class="fa fa-calculator"></i> Form Penilaian Kredit
</h5>

<form method="post">

<input type="hidden" name="id" value="<?php echo htmlspecialchars($assessment['id']) ?>">

<!-- Data Nasabah -->
<p class="section-title"><i class="fa fa-user"></i> Data Nasabah</p>
<div class="mb-3">
    <label class="form-label">Pilih Nasabah</label>
    <select name="customer_id" class="form-select shadow-sm" required>
        <option value="">-- Pilih Nasabah --</option>
        <?php foreach($customers as $c): ?>
        <option value="<?php echo $c['id'] ?>"
            <?php echo ($assessment['customer_id']==$c['id'])? 'selected' : '' ?>>
            <?php echo htmlspecialchars($c['full_name']) ?> — 
            Rp <?php echo number_format($c['income'],0,',','.') ?>
        </option>
        <?php endforeach; ?>
    </select>
</div>

<!-- Detail Kredit -->
<p class="section-title mt-4"><i class="fa fa-money-check"></i> Detail Kredit</p>
<div class="row mb-3">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Pinjaman</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input name="loan_amount" type="number" class="form-control shadow-sm"
                   required min="0" placeholder="Contoh: 10000000"
                   value="<?php echo htmlspecialchars($assessment['loan_amount']) ?>">
        </div>
        <small class="text-muted">Tanpa titik/koma</small>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Tenor (bulan)</label>
        <input name="loan_tenor" type="number" class="form-control shadow-sm"
               required min="1"
               value="<?php echo htmlspecialchars($assessment['loan_tenor']) ?>">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Tujuan Pengajuan</label>
    <input name="purpose" class="form-control shadow-sm"
           placeholder="Contoh: Modal usaha"
           value="<?php echo htmlspecialchars($assessment['purpose']) ?>">
</div>

<div class="mb-4">
    <label class="form-label">Catatan Tambahan</label>
    <textarea name="note" rows="3" class="form-control shadow-sm"
              placeholder="Masukkan catatan bila ada"><?php echo htmlspecialchars($assessment['note']) ?></textarea>
</textarea>
</div>

<!-- Button Action -->
<div class="d-flex gap-2">
    <button class="btn btn-primary px-3 shadow-sm">
        <i class="fa fa-save"></i> Hitung & Simpan
    </button>
    <a href="assessments.php" class="btn btn-outline-secondary px-3 shadow-sm">
        <i class="fa fa-arrow-left"></i> Batal
    </a>
</div>

</form>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
