<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    //
    public function redirectToGoogle(){
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(){
        try{
            $user = Socialite::driver('google')->user();
            //dd($user);
            $findUser = User::where(['google_id' => $user->getId(),'email'=>$user->email])->first();
            if($findUser){
                Auth::login($findUser);

                return redirect()->intended('dashboard');
            } else{
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => bcrypt('12345678'),
                    'profile_photo_path' => $user->avatar,
                ]);
                $newUser->addRole('user');
                Auth::login($newUser);
                return redirect()->intended('dashboard');
            }

        } catch(\Throwable $th){
            //throw $th
        }
    }


    public function redirectToFacebook(){
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback(){
        try{
            $user = Socialite::driver('facebook')->user();
            //dd($user);
            $findUser = User::where(['facebook_id' => $user->getId()])->first();
            if($findUser){
                Auth::login($findUser);
                return redirect()->intended('home');
            } else{
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'facebook_id' => $user->id,
                    'password' => bcrypt('12345678'),
                    'user_role' => '6',
                    'user_active' => '1',
                ]);

                Auth::login($newUser);
                return redirect()->intended('home');
            }

        } catch(\Throwable $th){
            //throw $th
        }
    }


    public function redirectToGithub(){
        return Socialite::driver('github')->redirect();
    }

    public function handleGithubCallback(){
        try{
            $user = Socialite::driver('github')->user();
            dd($user);
            $findUser = User::where(['github_id' => $user->getId()])->first();
            if($findUser){
                Auth::login($findUser);
                return redirect()->intended('home');
            } else{
                /* $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => bcrypt('12345678'),
                    'user_role' => '6',
                    'user_active' => '1',
                ]);

                Auth::login($newUser);
                return redirect()->intended('home'); */
            }

        } catch(\Throwable $th){
            //throw $th
        }
    }

}
