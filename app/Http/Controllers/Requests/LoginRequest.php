<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exception\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class LoginRequest extends FormRequest

{
      public function autorize()

      {
        return true ; 
      }

      public function rules ()
      {
        return [
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ];
      } 

      public function failedValidation(Validator $validator) {
        throw new HttpResponseException(response()->json([
            'success' =>false,
            'message' => 'validation error',
            'errors' => $validator->errors()
        ])); 
      }

}