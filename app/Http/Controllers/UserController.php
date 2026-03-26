<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\PlanService;
use App\Http\Requests\UserCreateRequest;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;
    protected $planService;

    public function __construct(UserService $userService, PlanService $planService)
    {
        $this->userService = $userService;
        $this->planService = $planService;
    }

    public function index()
    {
        $users = $this->userService->getAllUsers();

        return view('admin/users/index', compact('users'));
    }

    public function viewCreate()
    {
        $plans = $this->planService->getAllPlans();

        return view('admin/users/create', compact('plans'));
    }

    public function create(UserCreateRequest $request)
    {

        $this->userService->createUser($request->validated());

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function viewUpdate($id)
    {
        $user = $this->userService->find($id);

        $plans = $this->planService->getAllPlans();

        return view('admin/users/update', compact('user', 'plans'));
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $this->userService->updateUser($id, $request->validated());

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function delete($id)
    {
        $this->userService->deleteUser($id);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }   

    public function subscribePlan(Request $request)
    {
        $request->validate([
            'pricing-plan' => 'required|exists:plans,id',
        ]);

        $user = auth()->user();
        $planId = $request->input('pricing-plan');
        
        // Prevent subscribing to the same plan again
        if ($user->plan_id == $planId) {
            return back()->with('info', 'You are already subscribed to this plan.');
        }

        $plan = \App\Models\Plan::find($planId);
        
        $user->plan_id = $plan->id;
        
        // Calculate new expiration date if plan has duration
        if ($plan->duration_days) {
            $user->plan_expires_at = now()->addDays($plan->duration_days);
        } else {
            $user->plan_expires_at = null; // Lifetime or manual renewal
        }
        
        $user->save(); // The PlanHistory observer will automatically log this

        return back()->with('success', 'Successfully subscribed to ' . $plan->name . ' plan!');
    }
}
