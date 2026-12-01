<?php
require_once __DIR__ . '/vendor/autoload.php';
include './db/conn.php';
include './functions.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);



$mpdf = new \Mpdf\Mpdf();
$id=$_GET['id'] ?? 0;
$redirectto = $_GET['redirectto'] ? $_GET['redirectto'] : '';
if($redirectto=="productdetail.php"){
 $rows = fetch_single_data($connect, "SELECT * FROM products WHERE id = :id", ['id'=>$id]);
// print_r($rows);
$pdfContent = "<h1>Product Details</h1>";
$pdfContent .= "<p><strong>Name:</strong> ".$rows['name']."</p>";
$pdfContent .= "<p><strong>Description:</strong> ".$rows['description']."</p>";
$pdfContent .= "<p><strong>Quantity:</strong> ".$rows['quantity']."</p>";
$pdfContent .= "<p><strong>Created at:</strong> ".$rows['created_at']."</
p>";
$pdfContent .= "<p><strong>Updated at:</strong> ".$rows['updated_at']."</p>";
$mpdf->Addpage();
$mpdf->setFont('Times', 'BI', 20);
$mpdf->WriteCell(10,5,'Product Information',0,1);
$mpdf->WriteCell(5,10,$rows['name'],0,1);
$mpdf->WriteHTML($pdfContent);
$mpdf->Output($rows['name'].date('Y-m-d H:i:s').'.pdf', 'D');

}
else if($redirectto=="products.php"){
    $rows = fetch_data($connect, "SELECT * FROM products WHERE deleted = 0");

$pdfContent = "<h1>Products List</h1>";
$pdfContent .= "<table border='1' cellpadding='6' cellspacing='0' width='100%'>";
$pdfContent .= "<thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Quantity</th>
                        <th>Created at</th>
                        <th>Updated at</th>
                    </tr>
                </thead>
                <tbody>";

if (!empty($rows)) {
    foreach ($rows as $row) {
        $pdfContent .= "<tr>";
        $pdfContent .= "<td>" . htmlspecialchars($row['name'] ?? '') . "</td>";
        $pdfContent .= "<td>" . htmlspecialchars($row['description'] ?? '') . "</td>";
        $pdfContent .= "<td>" . htmlspecialchars($row['quantity'] ?? '') . "</td>";
        $pdfContent .= "<td>" . htmlspecialchars($row['created_at'] ?? '') . "</td>";
        $pdfContent .= "<td>" . htmlspecialchars($row['updated_at'] ?? '') . "</td>";
        $pdfContent .= "</tr>";
    }
} else {
    $pdfContent .= "<tr><td colspan='5'>No products found.</td></tr>";
}

// Close tbody and table AFTER the loop finishes
$pdfContent .= "</tbody></table>";

$mpdf->AddPage();
$mpdf->SetFont('Times', 'BI', 20);
$mpdf->WriteCell(0, 12, 'Products List', 0, 1);

$mpdf->WriteHTML($pdfContent);

// Avoid colons (:) and spaces in filenames for cross-OS compatibility
$filename = 'products_list_' . date('Y-m-d_H-i-s') . '.pdf';
$mpdf->Output($filename, 'D');
exit;
}

// $mpdf->WriteHTML('<h1>Hello World</h1>');
// $mpdf->SetFont('Times', 'BI', 8);
// $mpdf->WriteCell(10, 100, 'This is a test PDF generated using mPDF library.', 0, 1);
// $mpdf->Output('report.pdf', 'D');

?>
