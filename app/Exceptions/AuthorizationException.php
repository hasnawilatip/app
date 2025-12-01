<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class AuthorizationException extends CustomException
{
    public function __construct(
        string $message = 'Unauthorized access attempt',
        string $userMessage = 'Anda tidak memiliki akses untuk melakukan tindakan ini.',
        array $logData = []
    ) {
        parent::__construct(
            $message,
            403, // Forbidden
            'AUTHORIZATION_ERROR',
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

        return redirect()->route('home')
            ->with('error', $this->userMessage);
    }
}
