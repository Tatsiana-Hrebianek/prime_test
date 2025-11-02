<?php
namespace App\GraphQL\Mutations;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserLogin;

class AuthMutator
{
    public function login($root, array $args)
    {
        $credentials = [
            'email' => $args['email'],
            'password' => $args['password'],
        ];

        $user = User::where('email', $credentials['email'])->first();

        if(!$user || !Hash::check($credentials['password'], $user->password)) {
            throw new \Nuwave\Lighthouse\Exceptions\AuthenticationException('Invalid credentials');
        }

        //create token
        $token = $user->createToken('graphql-token')->plainTextToken;

        //store login
        $login = UserLogin::create([
            'user_id' => $user->id,
            'logged_in_at' => now(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        //update user's last_login_at
        $user->update(['last_login_at' => $login->logged_in_at]);

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ];
    }
}