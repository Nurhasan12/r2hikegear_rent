<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RentalStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $rules = [
            'payment_option' => 'nullable|in:none,partial,full',
            'payment_amount' => 'nullable|required_if:payment_option,partial|integer|min:1|max:2000000000',
            'payment_method' => 'nullable|required_if:payment_option,partial,full|in:cash,qris,transfer',
            'payment_key' => 'nullable|required_if:payment_option,partial,full|uuid',
            'payment_notes' => 'nullable|string|max:1000',
        ];

        if ($this->routeIs('admin.penyewa.activate')) {
            $rules += [
                'tgl_diambil' => 'required|date|before_or_equal:today',
                'jam_diambil' => 'nullable|date_format:H:i',
                'nama_pengambil' => 'required|string|max:255',
            ];
        }

        if ($this->routeIs('admin.penyewa.return')) {
            $rules += [
                'tgl_dikembalikan' => 'required|date|before_or_equal:today',
                'jam_dikembalikan' => 'nullable|date_format:H:i',
                'mode_cuci' => 'nullable|in:auto,direct_ready',
                'return_rental_amount' => 'nullable|required_with:return_late_fee_amount|integer|min:0|max:2000000000',
                'return_late_fee_amount' => 'nullable|required_with:return_rental_amount|integer|min:0|max:2000000000',
                'conditions' => 'nullable|array',
                'conditions.*.damaged_qty' => 'nullable|integer|min:0',
                'conditions.*.inspection_qty' => 'nullable|integer|min:0',
                'conditions.*.notes' => 'nullable|string|max:1000',
            ];
        }

        return $rules;
    }
}
