<?php
namespace App\GraphQL\Mutations;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class UserMutator
{
    public function save($root, array $args)
    {
        $data = $args['input'];
        // Validation
        $rules = [
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
        ];
        if (isset($data['id'])) {
            // unique except self
            $rules['email'][] = 'unique:users,email,'.$data['id'];
        } else {
            $rules['email'][] = 'unique:users,email';
            $rules['password'] = ['required','min:6'];
        }

        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if (isset($data['id'])) {
            $user = User::findOrFail($data['id']);
            $user->fill([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);
            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
        } else {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        }
        return $user;
    }

    public function delete($root, array $args)
    {
        $user = User::findOrFail($args['id']);
        $user->delete();
        return true;
    }
}
