<?php

namespace App\Exceptions;

use App\Traits\CommonResponse;
use Exception;
use Illuminate\Database\QueryException as DatabaseQueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * 自訂資料庫異常處理
 */
class QueryException extends Exception
{
    use CommonResponse;

    /** @var int 固定HTTP CODE */
    const HTTP_CODE = 409;

    public function __construct(private readonly DatabaseQueryException $base_exception)
    {
    }

    public function render(Request $request): JsonResponse
    {
        return match ($this->base_exception->getCode()) {
            "42S02" => $this->commonResponse([], self::HTTP_CODE, '資料表不存在'),
            default => $this->handleCommonError()
        };
    }

    /**
     * 處理已知的資料庫異常問題
     *
     * @return JsonResponse
     */
    private function handleCommonError(): JsonResponse
    {
        [$state, $code, $message] = $this->base_exception->errorInfo;

        return match ($code) {
            1451 => $this->commonResponse([], self::HTTP_CODE, '存在子項目, 無法刪除'),
            default => $this->commonResponse([], self::HTTP_CODE, "資料庫錯誤 - $message")
        };
    }
}
