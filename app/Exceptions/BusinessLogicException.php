<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class BusinessLogicException extends CustomException
{
    public function __construct(
        string $message = 'Business logic violation',
        string $userMessage = 'Operasi tidak dapat dilakukan karena melanggar aturan bisnis.',
        array $logData = [],
        int $statusCode = 422
    ) {
        parent::__construct(
            $message,
            $statusCode,
            'BUSINESS_LOGIC_ERROR',
            $userMessage,
            $logData
        );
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

        return redirect()->back()
            ->with('error', $this->userMessage)
            ->withInput();
    }
}
