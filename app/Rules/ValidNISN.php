<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidNISN implements Rule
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
        // NISN harus 10 digit angka
        if (!preg_match('/^\d{10}$/', $value)) {
            return false;
        }

        // Validasi checksum NISN (sederhana)
        // NISN yang valid tidak boleh semua angka sama
        if (preg_match('/^(\d)\1{9}$/', $value)) {
            return false;
        }

        // NISN tidak boleh dimulai dengan 0
        if (substr($value, 0, 1) === '0') {
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'NISN harus terdiri dari 10 digit angka yang valid dan tidak boleh dimulai dengan 0.';
    }
}
