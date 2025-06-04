<?php

namespace App\Transformers;

/**
 * 格式轉換器
 */
interface TransformerInterface
{
    public function transform($data);
}