<?php

declare(strict_types=1);

namespace Danilocgsilva\DocumentModeler;

interface RendererInterface
{
    public function generateFile(Document $document): void;
}
