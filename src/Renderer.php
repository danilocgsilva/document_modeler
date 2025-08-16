<?php

declare(strict_types=1);

namespace Danilocgsilva\DocumentModeler;

use Dompdf\Dompdf;

class Renderer implements RendererInterface
{
    public function generateFile(Document $document): void
    {
        $dompdf = new Dompdf();
        $html = <<<EOF
        <h1>Hello world</h1>
        EOF;
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        
    }
}

