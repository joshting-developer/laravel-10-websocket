<?php

return [

    /*
    |--------------------------------------------------------------------------
    | 驗證語句
    |--------------------------------------------------------------------------
    */

    'accepted'             => '「:attribute」必須接受。',
    'active_url'           => '「:attribute」不是有效的網址。',
    'after'                => '「:attribute」必須晚於 :date。',
    'after_or_equal'       => '「:attribute」必須等於或晚於 :date。',
    'alpha'                => '「:attribute」只能包含字母。',
    'alpha_dash'           => '「:attribute」只能包含字母、數字、連接符與底線。',
    'alpha_num'            => '「:attribute」只能包含字母與數字。',
    'array'                => '「:attribute」必須為陣列。',
    'before'               => '「:attribute」必須早於 :date。',
    'before_or_equal'      => '「:attribute」必須等於或早於 :date。',
    'between'              => [
        'numeric' => '「:attribute」必須介於 :min 到 :max。',
        'file'    => '「:attribute」大小必須介於 :min 到 :max KB。',
        'string'  => '「:attribute」長度必須介於 :min 到 :max 個字元。',
        'array'   => '「:attribute」必須有 :min 到 :max 個項目。',
    ],
    'boolean'              => '「:attribute」只能是 true 或 false。',
    'confirmed'            => '「:attribute」與確認欄位不一致。',
    'current_password'     => '密碼錯誤。',
    'date'                 => '「:attribute」不是有效日期。',
    'date_equals'          => '「:attribute」必須等於 :date。',
    'date_format'          => '「:attribute」格式必須為 :format。',
    'different'            => '「:attribute」與 :other 必須不同。',
    'digits'               => '「:attribute」必須是 :digits 位數。',
    'digits_between'       => '「:attribute」必須介於 :min 到 :max 位數。',
    'email'                => '「:attribute」必須是有效的電子郵件地址。',
    'ends_with'            => '「:attribute」必須以以下之一結尾：:values。',
    'exists'               => '選定的「:attribute」無效。',
    'file'                 => '「:attribute」必須是檔案。',
    'filled'               => '「:attribute」為必填。',
    'gt'                   => [
        'numeric' => '「:attribute」必須大於 :value。',
        'file'    => '「:attribute」必須大於 :value KB。',
        'string'  => '「:attribute」必須多於 :value 個字元。',
        'array'   => '「:attribute」必須多於 :value 個項目。',
    ],
    'gte'                  => [
        'numeric' => '「:attribute」必須大於或等於 :value。',
        'file'    => '「:attribute」必須大於或等於 :value KB。',
        'string'  => '「:attribute」必須多於或等於 :value 個字元。',
        'array'   => '「:attribute」必須有 :value 個或更多項目。',
    ],
    'image'                => '「:attribute」必須是圖片。',
    'in'                   => '選定的「:attribute」無效。',
    'in_array'             => '「:attribute」不存在於 :other 中。',
    'integer'              => '「:attribute」必須是整數。',
    'ip'                   => '「:attribute」必須是有效的 IP 位址。',
    'ipv4'                 => '「:attribute」必須是有效的 IPv4 位址。',
    'ipv6'                 => '「:attribute」必須是有效的 IPv6 位址。',
    'json'                 => '「:attribute」必須是有效的 JSON 字串。',
    'lt'                   => [
        'numeric' => '「:attribute」必須小於 :value。',
        'file'    => '「:attribute」必須小於 :value KB。',
        'string'  => '「:attribute」必須少於 :value 個字元。',
        'array'   => '「:attribute」必須少於 :value 個項目。',
    ],
    'lte'                  => [
        'numeric' => '「:attribute」必須小於或等於 :value。',
        'file'    => '「:attribute」必須小於或等於 :value KB。',
        'string'  => '「:attribute」必須少於或等於 :value 個字元。',
        'array'   => '「:attribute」不得超過 :value 個項目。',
    ],
    'max'                  => [
        'numeric' => '「:attribute」不得大於 :max。',
        'file'    => '「:attribute」不得大於 :max KB。',
        'string'  => '「:attribute」不得超過 :max 個字元。',
        'array'   => '「:attribute」不得超過 :max 個項目。',
    ],
    'mimes'                => '「:attribute」必須是以下類型的檔案：:values。',
    'mimetypes'            => '「:attribute」必須是以下類型的檔案：:values。',
    'min'                  => [
        'numeric' => '「:attribute」至少為 :min。',
        'file'    => '「:attribute」至少為 :min KB。',
        'string'  => '「:attribute」至少為 :min 個字元。',
        'array'   => '「:attribute」至少有 :min 個項目。',
    ],
    'not_in'               => '選定的「:attribute」無效。',
    'not_regex'            => '「:attribute」格式無效。',
    'numeric'              => '「:attribute」必須是數字。',
    'present'              => '「:attribute」欄位必須存在。',
    'regex'                => '「:attribute」格式無效。',
    'required'             => '「:attribute」為必填。',
    'required_if'          => '當 :other 為 :value 時，「:attribute」為必填。',
    'required_unless'      => '除非 :other 是 :values，「:attribute」為必填。',
    'required_with'        => '當 :values 存在時，「:attribute」為必填。',
    'required_with_all'    => '當 :values 存在時，「:attribute」為必填。',
    'required_without'     => '當 :values 不存在時，「:attribute」為必填。',
    'required_without_all' => '當 :values 均不存在時，「:attribute」為必填。',
    'same'                 => '「:attribute」與 :other 必須一致。',
    'size'                 => [
        'numeric' => '「:attribute」必須為 :size。',
        'file'    => '「:attribute」必須為 :size KB。',
        'string'  => '「:attribute」必須為 :size 個字元。',
        'array'   => '「:attribute」必須包含 :size 個項目。',
    ],
    'starts_with'          => '「:attribute」必須以以下之一開頭：:values。',
    'string'               => '「:attribute」必須為字串。',
    'timezone'             => '「:attribute」必須為有效的時區。',
    'unique'               => '「:attribute」已經被使用。',
    'uploaded'             => '「:attribute」上傳失敗。',
    'url'                  => '「:attribute」格式無效。',
    'uuid'                 => '「:attribute」必須是有效的 UUID。',

    /*
    |--------------------------------------------------------------------------
    | 自訂屬性名稱
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'code' => '代碼',
        'name' => '名稱',
        'email' => '電子郵件',
        // 你可以加更多欄位的中文名稱
    ],

];
