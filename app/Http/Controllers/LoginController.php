<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function handleLogin()
    {
        return view('login');
    }

    public function authentication()
    {
        $formFields = request()->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        if (auth()->attempt($formFields)) {
            request()->session()->regenerate();
            return redirect('/')->with('message', 'Login Successful');
        }

        return back()->withErrors(['email' => 'Invalid credential!'])->onlyInput('email');
    }


    public function logout(){
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerate();

        return redirect('login')->with('error','You have been logged out');

    }
}
