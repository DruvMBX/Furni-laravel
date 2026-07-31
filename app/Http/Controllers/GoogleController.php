<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginNotification;


use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;


class GoogleController extends Controller
{


   public function redirect()
    {
        return Socialite::driver('google')
            ->with([
                'prompt' => 'select_account',
            ])
            ->redirect();
    }



    public function callback()
    {

        $googleUser = Socialite::driver('google')->user();


        $user = User::updateOrCreate(

            [
                'email'=>$googleUser->email
            ],


            [

                'name'=>$googleUser->name,

                'google_id'=>$googleUser->id,

                'password'=>bcrypt(str()->random(16))

            ]

        );

        Auth::login($user);


        Mail::to($user->email)
            ->send(new LoginNotification($user));


        return redirect('/');

    }


}