<?php

namespace App\Services;

use Carbon\Carbon;
use App\Enums\UserRole;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserService
{
    protected $userRepository;
    protected $planService;

    public function __construct(UserRepositoryInterface $userRepository, PlanService $planService)
    {
        $this->userRepository = $userRepository;
        $this->planService = $planService;
    }

    public function getAllUsers()
    {
        return $this->userRepository->all();
    }

    public function find($id)
    {
        return $this->userRepository->find($id);
    }

    public function createUser(array $data)
    {
        $plan = $this->planService->findPlan($data['plan_id']);

        $data['password'] = Hash::make($data['password']);

        $data['is_active'] = $data['is_active'] ?? false;

        $data['plan_expires_at'] = Carbon::now()->addDays($plan->duration_days);

        return $this->userRepository->create($data);
    }

    public function updateUser($id, array $data)
    {
        $user = $this->userRepository->find($id);

        $data['is_active'] = $data['is_active'] ?? false;

        if (!empty($data['plan_expires_at'])) {
            $data['plan_expires_at'] = Carbon::parse($data['plan_expires_at']);
        }

        unset($data['email']);
        unset($data['embed_key']);
        unset($data['password']);

        return $this->userRepository->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->userRepository->delete($id);
    }
}