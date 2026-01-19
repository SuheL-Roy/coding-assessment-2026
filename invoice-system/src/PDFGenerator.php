<?php


class PDFGenerator {

    /**
     * Generate PDF from invoice (raw PDF, saves file)
     */
    public function generatePDF($invoice, $savePath = null) {
        if (!$savePath) {
            $savePath = 'invoice_' . $invoice->getId() . '.pdf';
        }

        // Build PDF text content
        $text = "BT /F1 14 Tf 50 800 Td (Invoice #" . $invoice->getId() . ") Tj ET\n";
        $text .= "BT /F1 12 Tf 50 780 Td (Customer: " . $invoice->getCustomer() . ") Tj ET\n";

        $y = 760;
        foreach ($invoice->getItems() as $item) {
            $qty = $item['qty'];
            $line = $item['name'] . " - $" . number_format($item['price'], 2) .
                    " x " . $qty . " = $" . number_format($item['price'] * $qty, 2);
            $text .= "BT /F1 12 Tf 50 $y Td (" . $line . ") Tj ET\n";
            $y -= 20;
        }

        $text .= "BT /F1 12 Tf 50 " . ($y - 10) . " Td (Total: $" . number_format($invoice->getTotal(), 2) . ") Tj ET\n";

        // Minimal PDF structure
        $pdf = "%PDF-1.4\n";
        $pdf .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
        $length = strlen($text);
        $pdf .= "4 0 obj\n<< /Length $length >>\nstream\n$text\nendstream\nendobj\n";
        $pdf .= "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $pdf .= "xref\n0 6\n0000000000 65535 f \n0000000010 00000 n \n0000000053 00000 n \n0000000100 00000 n \n0000000250 00000 n \n0000000350 00000 n \n";
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n400\n%%EOF";

        file_put_contents($savePath, $pdf);
        return $savePath;
    }

    /**
     * Export HTML version (optional)
     */
    public function exportHTML($invoice) {
        $html = '<html><head><title>Invoice</title></head><body>';
        $html .= '<h1>Invoice #' . $invoice->getId() . '</h1>';
        $html .= '<p>Customer: ' . htmlspecialchars($invoice->getCustomer()) . '</p>';
        $html .= '<table border="1">';
        $html .= '<tr><th>Item</th><th>Price</th><th>Quantity</th><th>Total</th></tr>';

        foreach ($invoice->getItems() as $item) {
            $qty = $item['qty'];
            $lineTotal = $item['price'] * $qty;
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($item['name']) . '</td>';
            $html .= '<td>$' . number_format($item['price'], 2) . '</td>';
            $html .= '<td>' . $qty . '</td>';
            $html .= '<td>$' . number_format($lineTotal, 2) . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';
        $html .= '<p><strong>Total: $' . number_format($invoice->getTotal(), 2) . '</strong></p>';
        $html .= '</body></html>';

        $filename = 'invoice_' . $invoice->getId() . '.html';
        file_put_contents($filename, $html);
        return $filename;
    }
}

// ======================
// Example Usage
// ======================
$invoice = new Invoice("demo");
$invoice->addItem("Product1", 2.5, 3);
$invoice->addItem("Product2", 1.8, 5);
$invoice->applyDiscount(10); // 10% discount

$pdfGen = new PDFGenerator();
$pdfFile = $pdfGen->generatePDF($invoice); // Generates PDF
$htmlFile = $pdfGen->exportHTML($invoice); // Generates HTML

echo "PDF generated at: " . $pdfFile . "\n";
echo "HTML generated at: " . $htmlFile . "\n";