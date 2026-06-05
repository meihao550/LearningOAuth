<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

Route::get('/home', function () {
    return view('welcome');
});

Route::get('/auth/redirect', function () {
    return Socialite::driver('github')->redirect();
});

Route::get('/auth/callback', function () {
    
    $githubUser = Socialite::driver('github')->user();
            $user = User::updateOrCreate([
                'email' => $githubUser->getEmail(),
            ], [
                'name' => $githubUser->getName() ?? $githubUser->getNickname() ?? 'GitHubユーザー',
                'password' => bcrypt(str()->random(16)), 
            ]);

        Auth::login($user);

        return redirect('/home');
    // $user->token
});