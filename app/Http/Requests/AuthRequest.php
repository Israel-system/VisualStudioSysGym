<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class AuthRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ];

        // Si es registro, agregar validación de nombre y confirmación de contraseña
        if ($this->isRegister()) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $rules['password_confirmation'] = ['required', 'same:password'];
        }

        return $rules;
    }

    /**
     * Verificar si es una solicitud de registro
     *
     * @return bool
     */
    protected function isRegister()
    {
        return $this->has('name') || $this->input('auth-toggle') === 'Registrarse';
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'El nombre completo es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Debe ser un email válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password_confirmation.required' => 'La confirmación de contraseña es obligatoria.',
            'password_confirmation.same' => 'Las contraseñas no coinciden.',
        ];
    }
}




