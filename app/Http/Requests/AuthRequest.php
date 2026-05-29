<?php

namespace App\Http\Requests;

use App\Traits\ApiResponser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuthRequest extends FormRequest
{
    use ApiResponser;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => $this->routeIs('register') ? ['required', 'string'] : ['string'],

            'email' => $this->routeIs('register') ? ['required', 'unique:users,email', 'email'] : ['required', 'email'],

            'password' => 'required|string',

            'c_password' => $this->routeIs('register') ? ['required', 'string', 'same:password'] : ['string', 'same:password'],

            'address' => $this->routeIs('register') ? ['required', 'string'] : ['string'],

            'cellphone' => $this->routeIs('register') ? ['required', 'string'] : ['string'],

            'postal_code' => $this->routeIs('register') ? ['required', 'string'] : ['string'],

            'province_id' => $this->routeIs('register') ? ['required', 'string'] : ['string'],

            'city_id' => $this->routeIs('register') ? ['required', 'string'] : ['string'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = $this->errorResponse($errors, 422);
        throw new HttpResponseException($response);
    }
}
