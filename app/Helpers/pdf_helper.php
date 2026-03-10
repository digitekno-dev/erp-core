<?php

use Dompdf\Dompdf;
use Dompdf\Options;

if (!function_exists('generate_pdf')) {
    function generate_pdf($html, $filename = 'document.pdf', $paper = 'A4', $orientation = 'portrait', $stream = TRUE) {
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();
        
        if ($stream) {
            $dompdf->stream($filename, ['Attachment' => 0]);
        } else {
            return $dompdf->output();
        }
    }
}