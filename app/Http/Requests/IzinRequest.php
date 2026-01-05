<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IzinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal' => 'required|date',
            'alasan'  => 'required|string|max:255',
            'status'  => 'nullable|in:pending,disetujui,ditolak',
        ];
    }
}
