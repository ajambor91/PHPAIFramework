<?php

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class GET extends Route
{
    public function __construct(string $path)
    {
        parent::__construct($path, ['GET']);
    }
}