<?php
// Server-side processing of the registration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }

function clean($k) { return trim(strip_tags($_POST[$k] ?? '')); }
$d = [];
foreach (['name','usn','email','phone','department','semester','category','address'] as $k) $d[$k] = clean($k);

$errors = [];
if (!preg_match('/^[A-Za-z][A-Za-z .]{2,49}$/', $d['name'])) $errors[] = 'Invalid name.';
if (!preg_match('/^[1-4][A-Za-z]{2}\d{2}[A-Za-z]{2}\d{3}$/', $d['usn'])) $errors[] = 'Invalid USN (example: 1RV21CS001).';
if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!preg_match('/^[6-9]\d{9}$/', $d['phone'])) $errors[] = 'Phone must be 10 digits starting with 6-9.';
if ($d['department'] === '') $errors[] = 'Department is required.';
if (!in_array($d['semester'], ['1','2','3','4','5','6','7','8'], true)) $errors[] = 'Semester must be 1-8.';
if ($d['category'] === '') $errors[] = 'Job category is required.';
if (strlen($d['address']) < 10 || strlen($d['address']) > 200) $errors[] = 'Address must be 10-200 characters.';

$e = fn($s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$ref = 'SP' . date('Ymd') . random_int(1000, 9999);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $errors ? 'Registration Failed' : 'Registration Successful' ?> – SarkariPath</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
<?php if ($errors): ?>
  <div class="top bad"><div class="tick">⚠️</div><h2 style="margin:0">Please fix the following</h2></div>
  <div class="body"><ul><?php foreach ($errors as $m) echo '<li>' . $e($m) . '</li>'; ?></ul>
  <a class="btn" href="javascript:history.back()">← Go Back</a></div>
<?php else: ?>
  <div class="top"><div class="tick">✅</div><h2 style="margin:0">Registration Successful!</h2>
    <p>Your details have been submitted successfully.</p></div>
  <div class="body">
    <table>
      <tr><td>Reference No.</td><td><?= $e($ref) ?></td></tr>
      <tr><td>Name</td><td><?= $e($d['name']) ?></td></tr>
      <tr><td>USN</td><td><?= $e(strtoupper($d['usn'])) ?></td></tr>
      <tr><td>Email</td><td><?= $e($d['email']) ?></td></tr>
      <tr><td>Phone</td><td><?= $e($d['phone']) ?></td></tr>
      <tr><td>Department</td><td><?= $e($d['department']) ?></td></tr>
      <tr><td>Semester</td><td><?= $e($d['semester']) ?></td></tr>
      <tr><td>Job Category</td><td><?= $e($d['category']) ?></td></tr>
      <tr><td>Address</td><td><?= nl2br($e($d['address'])) ?></td></tr>
      <tr><td>Submitted On</td><td><?= date('d M Y, h:i A') ?></td></tr>
    </table>
    <a class="btn" href="index.html">← Back to Home</a>
  </div>
<?php endif; ?>
</div></body></html>
