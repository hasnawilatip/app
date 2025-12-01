<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class ValidationException extends CustomException
{
    protected $errors;

    public function __construct(
        array $errors = [],
        string $message = 'Data yang diberikan tidak valid.',
        string $userMessage = 'Mohon periksa kembali data yang Anda masukkan.',
        array $logData = []
    ) {
        $this->errors = $errors;
        
        parent::__construct(
            $message,
            422, // Unprocessable Entity
            'VALIDATION_ERROR',
            $userMessage,
            array_merge($logData, ['validation_errors' => $errors])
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
                'errors' => $this->errors,
                'status_code' => $this->statusCode,
                'timestamp' => now()->toISOString(),
            ], $this->statusCode);
        }

        return redirect()->back()
            ->withErrors($this->errors)
            ->withInput()
            ->with('error', $this->userMessage);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
