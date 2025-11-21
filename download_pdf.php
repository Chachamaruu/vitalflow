<?php
require 'vendor/autoload.php';
require 'db_connect.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Check if ID is passed
if (!isset($_GET['id'])) {
    die("No user selected.");
}

$id = intval($_GET['id']);
$query = $conn->prepare("SELECT * FROM user_information WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();

// Dompdf setup
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);

$html = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { color: #c82333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #888; padding: 8px 12px; text-align: left; }
        th { background-color: #c82333; color: white; }
    </style>
</head>
<body>
    <h2>Blood Donation - User Information</h2>
    <table>
        <tr><th>Name</th><td>{$user['name']}</td></tr>
        <tr><th>Birthday</th><td>{$user['birthday']}</td></tr>
        <tr><th>Age</th><td>{$user['age']}</td></tr>
        <tr><th>Address</th><td>{$user['address']}</td></tr>
        <tr><th>City</th><td>{$user['city']}</td></tr>
        <tr><th>Province</th><td>{$user['province']}</td></tr>
        <tr><th>Nationality</th><td>{$user['nationality']}</td></tr>
        <tr><th>Religion</th><td>{$user['religion']}</td></tr>
        <tr><th>Blood Type</th><td>{$user['blood_type']}</td></tr>
    </table>
</body>
</html>
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output the PDF
$dompdf->stream("user_info_{$user['id']}.pdf", ["Attachment" => true]);
exit;
?>
