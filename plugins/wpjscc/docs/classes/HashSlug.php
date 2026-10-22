<?php 

namespace Wpjscc\Docs\Classes;

use League\CommonMark\Normalizer\TextNormalizerInterface;

class HashSlug implements \League\CommonMark\Normalizer\TextNormalizerInterface
{
    public function normalize(string $text, $context = null): string
    {
        return md5($text);
    }
}