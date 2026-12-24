<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SetPasswordRequest extends FormRequest
{
    /**
     * Das Passwort steht in rules() zuerst: Stimmt daran etwas nicht, geht es vor, und der Rest wird nicht mehr geprüft.
     *
     * @var bool
     */
    protected $stopOnFirstFailure = true;

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            // required erkennt nur gewöhnliche Leerzeichen; \S verlangt ein Zeichen, das auch kein geschütztes ist.
            'password' => ['bail', 'required', 'string', 'regex:/\S/u', 'min:'.config('auth.password_min_length')],
            'email' => ['bail', 'required', 'string', 'email'],
            'token' => ['bail', 'required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $min = config('auth.password_min_length');

        return [
            'password.required' => __('invitation.password_missing', ['min' => $min]),
            'password.string' => __('invitation.password_not_string', ['min' => $min]),
            'password.regex' => __('invitation.password_missing', ['min' => $min]),
            'password.min' => __('invitation.password_too_short', ['min' => $min]),
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($validator->errors()->has('password')) {
            parent::failedValidation($validator);
        }

        // Was an E-Mail-Adresse oder Schlüssel nicht stimmt, erfährt der neue Benutzer nicht einzeln, sondern dasselbe
        // wie bei einer Einladung, die nicht mehr gilt (UserController::setPassword).
        throw new HttpResponseException(response()->json(['message' => __('invitation.invalid', [
            'email' => config('auth.admin_email'),
        ])], 422));
    }
}
