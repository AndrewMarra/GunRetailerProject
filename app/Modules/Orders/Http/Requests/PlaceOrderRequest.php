<?php

namespace App\Modules\Orders\Http\Requests;

use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'shipping_method' => ['required', Rule::in(Order::SHIPPING_METHODS)],
            'ffl_dealer_id' => ['nullable', 'required_if:shipping_method,ffl_transfer', 'integer', 'exists:ffl_dealers,id'],
            'pickup_date' => ['nullable', 'required_if:shipping_method,in_store_pickup', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:500'],
            'agree_terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'agree_terms.accepted' => 'You must agree to the transfer terms before placing the order.',
            'ffl_dealer_id.required_if' => 'Choose an FFL dealer for the transfer.',
            'pickup_date.required_if' => 'Choose a pickup date.',
        ];
    }
}
