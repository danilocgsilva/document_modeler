<?php

declare(strict_types=1);

namespace Danilocgsilva\DocumentModeler;

class Document
{
    public function __construct(public readonly string $title) {}
}
