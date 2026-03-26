<?php

namespace App\Services;

use Carbon\Carbon;
use App\Enums\UserRole;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected $userRepository;
    protected $planService;

    public function __construct(UserRepositoryInterface $userRepository, PlanService $planService)
    {
        $this->userRepository = $userRepository;
        $this->planService = $planService;
    }

    public function login(array $credentials, bool $remember = false)
    {
        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'login' => 'Invalid email or password.',
            ]);
        }

        request()->session()->regenerate();

        return Auth::user();
    }

    public function registerUser(array $data)
    {
        $plan = $this->planService->findPlan($data['plan_id']);

        $data['role'] = UserRole::SUBSCRIBER;

        $data['password'] = Hash::make($data['password']);

        $data['plan_expires_at'] = Carbon::now()->addDays($plan->duration_days);

        return $this->userRepository->create($data);
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    public function updatePassword($user, string $newPassword)
    {
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }
}