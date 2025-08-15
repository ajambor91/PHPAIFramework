<?php

namespace Core\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class DELETE extends Route
{
    public function __construct(string $path)
    {
        parent::__construct($path, ['DELETE']);
    }
}