<?php
require_once __DIR__ . '/db.php';

function respond(string $message, bool $success = false, int $status = 200): never
{
    http_response_code($status);
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $title = $success ? 'Registration complete' : 'Registration error';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . $title . '</title><link rel="stylesheet" href="style.css"></head><body><main class="card"><h1>' . $title . '</h1><p>' . $safeMessage . '</p><p><a href="blood.html">Return to donor registration</a></p></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond('Please submit the donor registration form.', false, 405);
}

$donorId = trim($_POST['donorID'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$bloodType = trim($_POST['bloodType'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$availability = trim($_POST['availability'] ?? 'yes');
$allowedBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

if ($donorId === '' || !ctype_digit($donorId) || (int)$donorId < 1) {
    respond('Donor ID must be a positive whole number.', false, 400);
}
if ($name === '' || mb_strlen($name) > 100) {
    respond('Please enter a name of at most 100 characters.', false, 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    respond('Please enter a valid email address (maximum 254 characters).', false, 400);
}
if (!in_array($bloodType, $allowedBloodTypes, true)) {
    respond('Please select a valid blood type.', false, 400);
}
if ($contact === '' || strlen($contact) > 32) {
    respond('Please enter a contact number of at most 32 characters.', false, 400);
}
if (!in_array($availability, ['yes', 'no'], true)) {
    respond('Please select whether you are currently available.', false, 400);
}

try {
    $stmt = $conn->prepare('INSERT INTO donors (id, name, email, blood_type, contactnumber, availability) VALUES (?, ?, ?, ?, ?, ?)');
    $id = (int)$donorId;
    $stmt->bind_param('isssss', $id, $name, $email, $bloodType, $contact, $availability);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    respond('Your donor details have been saved successfully.', true);
} catch (mysqli_sql_exception $e) {
    error_log('Donor registration failed: ' . $e->getMessage());
    if ((int)$e->getCode() === 1062) {
        respond('That donor ID is already registered. Please use a different ID.', false, 409);
    }
    respond('We could not save your details. Please check the database setup and try again.', false, 500);
}
