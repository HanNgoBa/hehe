<?php

namespace App\Repositories\Eloquent;

use App\Models\Plan;
use App\Repositories\Interfaces\PlanRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PlanRepository implements PlanRepositoryInterface
{
    public function all(): Collection
    {
        return Plan::all();
    }

    public function allActive(): Collection
    {
        return Plan::where('is_active', true)->orderBy('price', 'asc')->get();
    }

    public function create(array $data): Plan
    {
        return Plan::create($data);
    }

    public function find($id): ?Plan
    {
        return Plan::find($id);
    }

    public function update($id, array $data): ?Plan
    {
        $plan = Plan::find($id);

        if ($plan) {
            $plan->update($data);
            return $plan;
        }

        return null;
    }

    public function delete($id): bool
    {
        $plan = Plan::find($id);

        if ($plan) {
            return $plan->delete();
        }

        return false;
    }
}