<?php

namespace App\Traits;

use DateTimeInterface;
use DateTimeZone;

/**
 * 共用回傳特徵
 */
trait UseDateSerialize {
    /**
     * 轉換時間戳時區
     *
     * @param 
     */
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->setTimezone(new DateTimeZone('Asia/Taipei'))->format('Y-m-d H:i:s');
    }   
}