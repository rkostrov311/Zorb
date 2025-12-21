<?php
if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/tfpdf/tfpdf.php';

function zorb_generate_invoice_pdf($booking) {

    $upload = wp_upload_dir();
    $dir = $upload['basedir'] . '/zorb-invoices';

    if (!file_exists($dir)) {
        wp_mkdir_p($dir);
    }

    $file = $dir . '/invoice-' . $booking['order_id'] . '.pdf';

    $pdf = new tFPDF();
    $pdf->AddPage();
    $pdf->AddFont('DejaVu','','DejaVuSans.ttf',true);
    $pdf->SetFont('DejaVu','',12);

    $pdf->Cell(0,10,'Invoice '.$booking['order_id'],0,1);
    $pdf->Ln(5);

    $rows = [
        'Activity' => $booking['activity'],
        'Date' => $booking['date'],
        'Time' => $booking['time'],
        'Players' => $booking['players'],
        'Total' => $booking['total'].' €',
        'Email' => $booking['email'],
        'Phone' => $booking['phone'] ?? '',
    ];

    foreach ($rows as $k => $v) {
        $pdf->Cell(0,8,$k.': '.$v,0,1);
    }

    $pdf->Ln(10);
    $pdf->Cell(0,8,'info@zorb.lv | +37129535888',0,1);

    $pdf->Output($file, 'F');

    return $upload['baseurl'] . '/zorb-invoices/invoice-' . $booking['order_id'] . '.pdf';
}
