<?php
// submit.php – validates the registration data on the server and returns formatted HTML.
header('Content-Type: text/html; charset=UTF-8');

function clean($v) {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}
function fail($errors) {
    http_response_code(422);
    echo '<h2>Registration failed</h2><p>Please fix the following and try again:</p><ul>';
    foreach ($errors as $e) echo '<li>' . $e . '</li>';
    echo '</ul>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<h2>Invalid request</h2><p>Please submit the form from the registration page.</p>';
    exit;
}

$name    = trim($_POST['name']    ?? '');
$usn     = strtoupper(trim($_POST['usn'] ?? ''));
$email   = trim($_POST['email']   ?? '');
$phone   = trim($_POST['phone']   ?? '');
$dob     = trim($_POST['dob']     ?? '');
$course  = trim($_POST['course']  ?? '');
$gender  = trim($_POST['gender']  ?? '');
$address = trim($_POST['address'] ?? '');
$interests = isset($_POST['interests']) && is_array($_POST['interests']) ? $_POST['interests'] : [];

$errors = [];
if (!preg_match('/^[A-Za-z .]{3,50}$/', $name))                $errors[] = 'Name must be 3–50 letters.';
if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $usn)) $errors[] = 'USN format is invalid.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))                $errors[] = 'Email address is invalid.';
if (!preg_match('/^[6-9][0-9]{9}$/', $phone))                  $errors[] = 'Mobile number must be 10 digits.';
$d = DateTime::createFromFormat('Y-m-d', $dob);
if (!$d || $d->format('Y-m-d') !== $dob || $d >= new DateTime()) $errors[] = 'Date of birth is invalid.';
if ($course === '')                                            $errors[] = 'Course is required.';
if (!in_array($gender, ['Male', 'Female', 'Other'], true))     $errors[] = 'Gender is required.';
if (count($interests) === 0)                                   $errors[] = 'Select at least one interest.';
if (strlen($address) < 10)                                     $errors[] = 'Address is too short.';
if ($errors) fail(array_map('htmlspecialchars', $errors));

$age = $d->diff(new DateTime())->y;
$regId = 'REG' . date('ymd') . strtoupper(substr(md5($usn . microtime()), 0, 5));
$when  = date('d M Y, h:i A');
?>
<h2>Registration successful</h2>
<p class="sub">Registration ID <strong><?= $regId ?></strong> &middot; <?= $when ?></p>
<table class="details">
  <tr><th>Full name</th><td><?= clean($name) ?></td></tr>
  <tr><th>USN</th><td><?= clean($usn) ?></td></tr>
  <tr><th>Email</th><td><?= clean($email) ?></td></tr>
  <tr><th>Mobile</th><td><?= clean($phone) ?></td></tr>
  <tr><th>Date of birth</th><td><?= $d->format('d M Y') ?> (<?= $age ?> years)</td></tr>
  <tr><th>Gender</th><td><?= clean($gender) ?></td></tr>
  <tr><th>Course</th><td><?= clean($course) ?></td></tr>
  <tr><th>Interests</th><td><?php foreach ($interests as $i) echo '<span class="tag">' . clean($i) . '</span>'; ?></td></tr>
  <tr><th>Address</th><td><?= nl2br(clean($address)) ?></td></tr>
</table>
<button type="button" id="printBtn" class="print-btn">Print this page</button>
