<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
class LoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }
    public function handleGoogleCallback()
    {
      try{
          $googleUser = Socialite::driver('google')->user();
          $user = User::updateOrCreate(
            [
                'google_id'=>$googleUser->getId(),
            ],
            [
                'name'=>$googleUser->getName(),
                'email'=>$googleUser->getEmail(),
                'avatar'=>$googleUser->getAvatar(),
            ]
            );
        
        Auth::login($user);
        return redirect('/dashboard');
      }
     catch (\Exception $e){
            return redirect('/login');
        }
    }
}
