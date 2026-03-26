<?php

namespace App\Services;

use App\Repositories\Interfaces\PlanRepositoryInterface;

class PlanService
{
    protected $planRepository;

    public function __construct(PlanRepositoryInterface $planRepository)
    {
        $this->planRepository = $planRepository;
    }

    public function getAllPlans()
    {
        return $this->planRepository->all();
    }

    public function getAllActivePlans()
    {
        return $this->planRepository->allActive();
    }

    public function createPlan(array $data)
    {
        $data['is_active'] = $data['is_active'] ?? false;

        return $this->planRepository->create($data);
    }

    public function findPlan($id)
    {
        return $this->planRepository->find($id);
    }

    public function updatePlan($id, array $data)
    {
        $data['is_active'] = $data['is_active'] ?? false;
        
        return $this->planRepository->update($id, $data);
    }

    public function deletePlan($id)
    {
        return $this->planRepository->delete($id);
    }
}