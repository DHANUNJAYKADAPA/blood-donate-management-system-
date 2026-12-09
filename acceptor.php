<?php
require_once __DIR__ . '/db.php';

function searchError(string $message, int $status = 400): never
{
    http_response_code($status);
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Donor search</title><link rel="stylesheet" href="style.css"></head><body><main class="card"><h1>Donor search</h1><p>' . $safeMessage . '</p><p><a href="accept.html">Try another search</a></p></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    searchError('Please use the donor search form.', 405);
}

$bloodGroup = trim($_POST['bloodGroup'] ?? '');
$allowedBloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
if (!in_array($bloodGroup, $allowedBloodTypes, true)) {
    searchError('Please enter a valid blood group.');
}

try {
    $stmt = $conn->prepare("SELECT name, contactnumber, email FROM donors WHERE blood_type = ? AND availability = 'yes' ORDER BY name");
    $stmt->bind_param('s', $bloodGroup);
    $stmt->execute();
    $stmt->bind_result($name, $contact, $email);

    $safeBloodGroup = htmlspecialchars($bloodGroup, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Donor search results</title><link rel="stylesheet" href="style.css"></head><body><main class="card"><h1>Available ' . $safeBloodGroup . ' donors</h1><ul>';
    $found = false;
    while ($stmt->fetch()) {
        $found = true;
        $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeContact = htmlspecialchars($contact, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeEmail = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        echo '<li>' . $safeName . ' — ' . $safeContact . ' — <a href="mailto:' . $safeEmail . '">' . $safeEmail . '</a></li>';
    }
    echo '</ul>';
    if (!$found) {
        echo '<p>No available donors were found for this blood group.</p>';
    }
    echo '<p><a href="accept.html">Search again</a></p></main></body></html>';
    $stmt->close();
    $conn->close();
} catch (mysqli_sql_exception $e) {
    error_log('Donor search failed: ' . $e->getMessage());
    searchError('The donor search could not be completed. Please check the database setup and try again.', 500);
}
