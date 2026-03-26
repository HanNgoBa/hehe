<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Services\AuthService;
use App\Services\PlanService;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $authService;
    protected $planService;

    public function __construct(AuthService $authService, PlanService $planService)
    {
        $this->authService = $authService;
        $this->planService = $planService;
    }

    public function loginView()
    {
        return view('auth/login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        try {
            $user = $this->authService->login($credentials, $request->boolean('remember'));

            if ($user['role'] === UserRole::ADMINISTRATOR) {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/dashboard');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function registerView()
    {
        $plans = $this->planService->getAllActivePlans();

        return view('auth/register', compact('plans'));
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->authService->registerUser($request->validated());

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Registration successful.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $this->authService->updatePassword(Auth::user(), $request->password);

        return back()->with('success', 'Password has been successfully updated.');
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect('/');
    }
}