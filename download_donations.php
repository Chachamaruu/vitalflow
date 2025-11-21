<?php
session_start();
require_once 'db_connect.php';
require_once 'vendor/autoload.php'; // Make sure DOMPDF is installed

use Dompdf\Dompdf;

// Check if worker is logged in
if (!isset($_SESSION['worker_logged_in']) || $_SESSION['worker_logged_in'] !== true) {
    header("Location: worker_login.php");
    exit;
}

// Fetch donations
$sql = "SELECT d.id, u.fullname, d.blood_type, d.quantity_ml, d.donation_date
        FROM donations d
        JOIN users u ON d.user_id = u.id
        ORDER BY d.donation_date DESC";
$result = $conn->query($sql);

// Build HTML for PDF
$html = '
<h2 style="text-align:center;">Donations Report</h2>
<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Donor Name</th>
            <th>Blood Type</th>
            <th>Quantity (ml)</th>
            <th>Donation Date</th>
        </tr>
    </thead>
    <tbody>';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $html .= '<tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['fullname'].'</td>
                    <td>'.$row['blood_type'].'</td>
                    <td>'.$row['quantity_ml'].'</td>
                    <td>'.$row['donation_date'].'</td>
                  </tr>';
    }
} else {
    $html .= '<tr><td colspan="5" style="text-align:center;">No donations found</td></tr>';
}

$html .= '</tbody></table>';

// Initialize DOMPDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);

// (Optional) Setup paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the PDF
$dompdf->render();

// Output PDF to browser
$dompdf->stream("donations_report.pdf", ["Attachment" => true]);
exit;
