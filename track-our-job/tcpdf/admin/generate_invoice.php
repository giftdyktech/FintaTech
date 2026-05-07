<?php
require_once('../tcpdf/tcpdf.php');
include '../db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM jobs WHERE id = $id");
$job = $result->fetch_assoc();

$pdf = new TCPDF();
$pdf->AddPage();

$html = '
<h2 style="text-align:center;">FINTA TECH</h2>
<h4 style="text-align:center;">INVOICE</h4>
<hr>
<table cellpadding="5">
  <tr>
    <td><strong>Client:</strong> ' . $job['client_name'] . '</td>
    <td><strong>Date:</strong> ' . $job['date_received'] . '</td>
  </tr>
  <tr>
    <td><strong>Tracking #:</strong> ' . $job['tracking_number'] . '</td>
    <td><strong>Invoice #:</strong> ' . $job['invoice_number'] . '</td>
  </tr>
  <tr>
    <td colspan="2"><strong>Project:</strong> ' . $job['project_title'] . '</td>
  </tr>
</table>

<br><br>
<table border="1" cellpadding="6">
  <thead>
    <tr style="background-color:#f2f2f2;">
      <th>Description</th>
      <th>Amount (₦)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Project Charges</td>
      <td>' . number_format($job['invoice_amount'], 2) . '</td>
    </tr>
  </tbody>
</table>

<br>
<p><strong>Payment Status:</strong> ' . $job['payment_status'] . '</p>
<p><strong>Notes:</strong> ' . $job['notes'] . '</p>
<hr>
<p style="text-align:center;">Thank you for your business!</p>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Invoice_' . $job['invoice_number'] . '.pdf', 'I');
