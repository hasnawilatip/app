<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidIndonesianPhone implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Remove all non-digit characters for validation
        $cleanNumber = preg_replace('/[^0-9]/', '', $value);

        // Check if it's a valid Indonesian phone number
        // Mobile numbers: starts with 08, length 10-13
        if (preg_match('/^08\d{8,11}$/', $cleanNumber)) {
            return true;
        }

        // International format: starts with 628, length 12-15
        if (preg_match('/^628\d{8,11}$/', $cleanNumber)) {
            return true;
        }

        // Landline numbers: starts with 0, area code 2-3 digits, then 6-8 digits
        if (preg_match('/^0(2[1-9]|[3-9]\d)\d{6,8}$/', $cleanNumber)) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Nomor telepon harus berupa nomor telepon Indonesia yang valid (contoh: 08123456789 atau 021-12345678).';
    }
}
