<?php
require_once 'config.php';


function login($username, $password){
$pdo = getPDO();
$sql = "SELECT * FROM users WHERE username = :u AND password = SHA2(:p,256)";
$stmt = $pdo->prepare($sql);
$stmt->execute([':u'=>$username, ':p'=>$password]);
return $stmt->fetch();
}


function getCustomers($q = ''){
    $pdo = getPDO();

    if($q){
        $stmt = $pdo->prepare("
            SELECT * FROM customers 
            WHERE full_name LIKE :q OR nik LIKE :q 
            ORDER BY created_at ASC
        ");
        $stmt->execute([':q' => '%'.$q.'%']);
    } else {
        $stmt = $pdo->query("
            SELECT * FROM customers 
            ORDER BY created_at ASC
        ");
    }

    return $stmt->fetchAll();
}



function getCustomer($id){
$pdo = getPDO();
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id=:id");
$stmt->execute([':id'=>$id]);
return $stmt->fetch();
}


function saveCustomer($data){
$pdo = getPDO();
if(!empty($data['id'])){
$stmt = $pdo->prepare("UPDATE customers SET full_name=:name, nik=:nik, phone=:phone, address=:addr, income=:income WHERE id=:id");
$stmt->execute([
':name'=>$data['full_name'], ':nik'=>$data['nik'], ':phone'=>$data['phone'], ':addr'=>$data['address'], ':income'=>$data['income'], ':id'=>$data['id']
]);
return $data['id'];
}else{
$stmt = $pdo->prepare("INSERT INTO customers (full_name, nik, phone, address, income) VALUES (:name,:nik,:phone,:addr,:income)");
$stmt->execute([
':name'=>$data['full_name'], ':nik'=>$data['nik'], ':phone'=>$data['phone'], ':addr'=>$data['address'], ':income'=>$data['income']
]);
return $pdo->lastInsertId();
}
}

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}


function deleteCustomer($id){
$pdo = getPDO();
$stmt = $pdo->prepare("DELETE FROM customers WHERE id=:id");
return $stmt->execute([':id'=>$id]);
}
function calculateScore($income, $loan_amount, $tenor){
$score = 0;
// Income score (max 40)
if($income >= 20000000) $score += 40;
else if($income >= 10000000) $score += 30;
else if($income >= 5000000) $score += 20;
else $score += 10;


// Ratio score (loan_amount / income) (max 40)
$ratio = $loan_amount / max(1,$income);
if($ratio <= 1) $score += 40;
else if($ratio <= 2) $score += 25;
else if($ratio <= 3) $score += 10;
else $score += 0;


// Tenor score (max 20)
if($tenor <= 12) $score += 20;
else if($tenor <= 24) $score += 12;
else $score += 6;


return (int) min(100, $score);
}


function saveAssessment($data){
$pdo = getPDO();
if(!empty($data['id'])){
$stmt = $pdo->prepare("UPDATE assessments SET customer_id=:cid, loan_amount=:la, loan_tenor=:lt, purpose=:p, score=:s, decision=:d, note=:n WHERE id=:id");
$stmt->execute([
':cid'=>$data['customer_id'], ':la'=>$data['loan_amount'], ':lt'=>$data['loan_tenor'], ':p'=>$data['purpose'], ':s'=>$data['score'], ':d'=>$data['decision'], ':n'=>$data['note'], ':id'=>$data['id']
]);
return $data['id'];
}else{
$stmt = $pdo->prepare("INSERT INTO assessments (customer_id, loan_amount, loan_tenor, purpose, score, decision, note) VALUES (:cid,:la,:lt,:p,:s,:d,:n)");
$stmt->execute([
':cid'=>$data['customer_id'], ':la'=>$data['loan_amount'], ':lt'=>$data['loan_tenor'], ':p'=>$data['purpose'], ':s'=>$data['score'], ':d'=>$data['decision'], ':n'=>$data['note']
]);
return $pdo->lastInsertId();
}
}

function getAssessments(){
    $pdo = getPDO();
    $stmt = $pdo->query("
        SELECT a.*, c.full_name 
        FROM assessments a 
        JOIN customers c ON a.customer_id=c.id 
        ORDER BY a.id ASC
    ");
    return $stmt->fetchAll();
}


function getAssessment($id){
$pdo = getPDO();
$stmt = $pdo->prepare("SELECT a.*, c.full_name, c.income FROM assessments a JOIN customers c ON a.customer_id=c.id WHERE a.id=:id");
$stmt->execute([':id'=>$id]);
return $stmt->fetch();
}
?>