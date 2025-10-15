<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'service_no' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'username' => $input['service_no'], // Use service_no as username
            'service_no' => $input['service_no'],
            'service_number' => $input['service_no'], // Also populate service_number field
            // Keep the database compatibility: users.email is non-null + unique in current schema.
            // We synthesize an internal email from service_no to satisfy constraints.
            'email' => $input['service_no'].'@noemail.local',
            'password' => Hash::make($input['password']),
        ]);
    }
}
