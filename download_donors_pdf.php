<?php
require_once 'db_connect.php';
require_once 'vendor/autoload.php'; // make sure dompdf is installed via composer

use Dompdf\Dompdf;

// Fetch donors
$result = $conn->query("SELECT ui.id, u.fullname, ui.age, ui.birthday, ui.address, ui.city, ui.province, ui.nationality, ui.religion, ui.blood_type 
                        FROM user_information ui
                        JOIN users u ON ui.user_id = u.id
                        ORDER BY ui.id DESC");

// Build HTML
$html = '<h2 style="text-align:center;">Donor Information</h2>';
$html .= '<table border="1" width="100%" cellspacing="0" cellpadding="5">';
$html .= '<tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Birthday</th>
            <th>Address</th>
            <th>City</th>
            <th>Province</th>
            <th>Nationality</th>
            <th>Religion</th>
            <th>Blood Type</th>
          </tr>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
                <td>'.$row['id'].'</td>
                <td>'.htmlspecialchars($row['fullname']).'</td>
                <td>'.htmlspecialchars($row['age']).'</td>
                <td>'.htmlspecialchars($row['birthday']).'</td>
                <td>'.htmlspecialchars($row['address']).'</td>
                <td>'.htmlspecialchars($row['city']).'</td>
                <td>'.htmlspecialchars($row['province']).'</td>
                <td>'.htmlspecialchars($row['nationality']).'</td>
                <td>'.htmlspecialchars($row['religion']).'</td>
                <td>'.htmlspecialchars($row['blood_type']).'</td>
              </tr>';
}

$html .= '</table>';

// Initialize DOMPDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Output PDF
$dompdf->stream("donors_list.pdf", ["Attachment" => 1]);
exit;
