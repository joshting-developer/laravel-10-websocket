<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 共用回傳特徵
 */
trait CommonResponse {
    /**
     * 通用回傳
     *
     * @param mixed $data
     * @param int $code
     * @param string $message
     * @param $custom_code
     *
     * @return JsonResponse
     */
    protected function commonResponse($data = [], int $code = 200, string $message = '', $custom_code = null): JsonResponse
    {
        $custom_code = $custom_code ?? $code;

        return response()->json($this->buildResponseConstruct($data, $custom_code, $message), $code);
    }

    protected function responsePaginate(LengthAwarePaginator $data, int $code = 200, string $message = ''): JsonResponse
    {
        return $this->commonResponse(
            [
                'data'        => $data->getCollection(),
                'total'       => $data->total(),
                'currentPage' => $data->currentPage(),
                'perPage'     => $data->perPage(),
                'lastPage'    => $data->lastPage()
            ]
        );
    }

    /**
     * 查詢成功回傳
     *
     * @param mixed $data
     * @param int $code
     * @param string $message
     *
     * @return JsonResponse
     */
    protected function responseSuccess($data = [], int $code = 200, string $message = ''): JsonResponse
    {
        return  $this->commonResponse($data, $code, $message);
    }

    /**
     * 建立成功回傳, 注意204的回傳不會有資料, 可以使用 responseSuccess 代替
     *
     * @param mixed $data
     * @param int $code
     * @param string $message
     *
     * @return JsonResponse
     */
    protected function responseCreated($data = [], int $code = 204, string $message = ''): JsonResponse
    {
        return $this->commonResponse($data, $code, $message);
    }

    /**
     * 更新成功回傳
     *
     * @param mixed $data
     * @param int $code
     * @param string $message
     *
     * @return JsonResponse
     */
    protected function responseUpdated($data = [], int $code = 200, string $message = ''): JsonResponse
    {
        return $this->commonResponse($data, $code, $message);
    }

    /**
     * 更新成功回傳
     *
     * @param mixed $data
     * @param string $message
     *
     * @return JsonResponse
     */
    protected function responseDeleted($data = [], string $message = ''): JsonResponse
    {
        $code = empty($data) ? 204 : 200;
    
        return $this->commonResponse($data, $code, $message);
    }

    /**
     * 建立回傳結構
     *
     * @param $data
     * @param $code
     * @param string $message
     *
     * @return array
     */
    private function buildResponseConstruct($data, $code, string $message): array
    {
        return ['data' => $data, 'code' => $code, 'message' => $message];
    }
}