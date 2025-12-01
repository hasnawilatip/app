<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CustomException extends Exception
{
    protected $statusCode;
    protected $errorCode;
    protected $userMessage;
    protected $logData;

    public function __construct(
        string $message = '',
        int $statusCode = 500,
        string $errorCode = 'INTERNAL_ERROR',
        string $userMessage = 'Terjadi kesalahan pada sistem.',
        array $logData = [],
        Exception $previous = null
    ) {
        $this->statusCode = $statusCode;
        $this->errorCode = $errorCode;
        $this->userMessage = $userMessage;
        $this->logData = $logData;

        parent::__construct($message, 0, $previous);
    }

    /**
     * Report the exception.
     *
     * @return bool|null
     */
    public function report()
    {
        \Log::error($this->getMessage(), [
            'error_code' => $this->errorCode,
            'status_code' => $this->statusCode,
            'user_message' => $this->userMessage,
            'additional_data' => $this->logData,
            'trace' => $this->getTraceAsString(),
            'url' => request()->fullUrl(),
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error_code' => $this->errorCode,
                'message' => $this->userMessage,
                'status_code' => $this->statusCode,
                'timestamp' => now()->toISOString(),
            ], $this->statusCode);
        }

        return response()->view('errors.custom', [
            'errorCode' => $this->errorCode,
            'message' => $this->userMessage,
            'statusCode' => $this->statusCode,
        ], $this->statusCode);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    public function getUserMessage(): string
    {
        return $this->userMessage;
    }
}
