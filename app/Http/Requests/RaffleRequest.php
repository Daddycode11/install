<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RaffleRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->can('admin.raffle.manage'); // adjust permission
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prize_amount' => 'required|numeric|min:0',
            'winners_count' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
            'end_date' => 'nullable|date',
        ];
    }
}