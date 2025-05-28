<?php

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * 共用回傳特徵
 */
trait UseUuid {
    /**
     * 建立時同步建立uuid
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * 使 Api 以 uuid 來搜尋 model
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}