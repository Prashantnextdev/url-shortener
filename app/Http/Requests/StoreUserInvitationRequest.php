<?php

namespace App\Http\Requests;

use App\Services\UserInvitationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(UserInvitationService::class)->availableRolesFor($this->user()) !== [];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $roles = app(UserInvitationService::class)->availableRolesFor($this->user());

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in($roles)],
            'company_id' => [
                Rule::requiredIf($this->user()->isSuperAdmin()),
                'nullable',
                'integer',
                'exists:companies,id',
            ],
        ];
    }
}
