<?php 

namespace App\Repositories\Interfaces;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Collection;

interface PlanRepositoryInterface {
    public function all() : Collection;

    public function allActive() : Collection;

    public function create(array $data) : Plan;

    public function find($id) : ?Plan;

    public function update($id, array $data) : ?Plan;
    
    public function delete($id) : bool;
}