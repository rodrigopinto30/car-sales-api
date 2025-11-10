<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class StoreSaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */


    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user && $user->can('create-sales');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'car_id'        => ['required', 'integer', 'exists:cars,id'],
            'client_id'     => ['required', 'integer', 'exists:users,id'],
            'employee_id'   => ['required', 'integer', 'exists:users,id'],
            'reservation_id' => ['nullable', 'integer', 'exists:reservations,id'],

            'sale_date'     => ['required', 'date'],
            'final_price'   => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'string', Rule::in(['Cash', 'Credit', 'Loan', 'Transfer'])],
        ];
    }

    public function messages(): array
    {
        return [
            'car_id.exists'     => 'The selected car does not exist.',
            'client_id.exists'  => 'The selected client (buyer) does not exist.',
            'employee_id.exists' => 'The selected employee (seller) does not exist.',
            'payment_method.in' => 'The payment method must be one of: Cash, Credit, Loan, or Transfer.',
        ];
    }
}
