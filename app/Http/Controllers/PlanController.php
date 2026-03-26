<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\PlanService;
use App\Http\Requests\PlanRequest;
use Illuminate\Http\Request;


class PlanController extends Controller
{
    protected $planService;

    public function __construct(PlanService $planService) {
        $this->planService = $planService;
    }
    
    public function index()
    {
        $plans = $this->planService->getAllPlans();
        
        return view('admin/plans/index', compact('plans'));
    }

    public function viewCreate()
    {
        return view('admin/plans/create');
    }

    public function create(PlanRequest $request)
    {
        $plan = $this->planService->createPlan($request->validated());

        return redirect()->route('plans.index')->with('success', 'Plan created successfully!');
    }

    public function viewUpdate($id)
    {
        $plan = $this->planService->findPlan($id);

        return view('admin/plans/update', compact('plan'));
    }

    public function update(PlanRequest $request, $id)
    {
        $plan = $this->planService->updatePlan($id, $request->validated());

        return redirect()->route('plans.index')->with('success', 'Plan updated successfully!');
    }

    public function delete($id)
    {
        $this->planService->deletePlan($id);

        return redirect()->back()->with('success', 'Plan deleted successfully!');
    }
}
