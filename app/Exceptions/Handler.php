<?php

namespace App\Exceptions;

use App\Traits\CommonResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException as DatabaseQueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Str;
use Throwable;

class Handler extends ExceptionHandler
{
    use CommonResponse;

    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            Log::error('Error Happend', [$e]);
        });
    }

    public function render($request, Throwable $e)
    {
        return match (get_class($e)) {
            DatabaseQueryException::class => throw new QueryException($e),
            ModelNotFoundException::class => $this->commonResponse(code: 404, message: 'Not Found'),
            NotFoundHttpException::class => $this->handleNotFoundHttpException($request, $e),
            default => parent::render($request, $e)
        };
    }

    /**
     * 處理 RouteNotFound的回傳, 如果是api則回傳Json, 如果是頁面則回傳html
     *
     * @param $request
     * @param NotFoundHttpException $exception
     */
    private function handleNotFoundHttpException($request, NotFoundHttpException $exception)
    {
        $path = $request->getPathInfo();

        if (Str::contains($path, '/api/')) {
            return $this->commonResponse(code: 404, message: 'API Not Found');
        }

        return parent::render($request, $exception);
    }
}
