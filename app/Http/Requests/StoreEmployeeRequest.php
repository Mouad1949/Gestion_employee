<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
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
          'first_name' => 'required|string|max:255',
          'last_name' => 'required|string|max:255',
          'email' => 'required|email|unique:users',
          'poste' => 'required|string|max:255',
        ];
    }

    public function messages(){
      return 
      [
        'first_name.required'=> 'Enter your first name',
        'last_name.required'=> 'Enter your last name',
        'email.required'=> 'Enter your email',
        'poste.required'=> 'Enter your poste',
      ];
    }
  }