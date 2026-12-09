<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Helpers\WebResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        try {
            if (Auth::check()) {
                return redirect(route('admin'));
            }

            return WebResponse::success(view('elitvid.admin.auth.login'));
        } catch (\Exception $e) {
            return WebResponse::error($e, true);
        }
    }

    public function logout()
    {
        try {
            Auth::logout();

            return WebResponse::success(redirect(route('login')));
        } catch (\Exception $e) {
            return WebResponse::error($e, true);
        }
    }

    public function login(LoginRequest $request)
    {
        if (Auth::check()) {
            return redirect(route('admin'));
        }

        // без try: ошибка входа и лимит попыток — ValidationException, её показывает форма (спека 041)
        $request->authenticate();
        $request->session()->regenerate();

        return redirect(route('admin'));
    }
}
