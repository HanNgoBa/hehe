<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
        'plan_id',
        'plan_expires_at',
        'embed_key',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'plan_expires_at' => 'datetime',
            'role' => UserRole::class ,
            'is_active' => 'boolean',
        ];
    }

    /**
     * Automatically generate embed_key when creating a new user.
     */
    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->embed_key)) {
                $user->embed_key = Str::random(16);
            }
        });

        static::updated(function ($user) {
            if ($user->wasChanged('plan_id')) {
                $oldPlanId = $user->getOriginal('plan_id');
                $newPlanId = $user->plan_id;

                $actionType = 'upgrade'; // Default

                if ($oldPlanId && $newPlanId) {
                    $oldPlan = Plan::find($oldPlanId);
                    $newPlan = Plan::find($newPlanId);
                    if ($oldPlan && $newPlan) {
                        $actionType = $newPlan->price >= $oldPlan->price ? 'upgrade' : 'downgrade';
                    }
                }
                elseif (!$oldPlanId && $newPlanId) {
                    $actionType = 'upgrade';
                }
                elseif ($oldPlanId && (!$newPlanId || $newPlanId == 0)) {
                    $actionType = 'cancelled';
                }

                if (auth()->check() && auth()->id() !== $user->id) {
                    $actionType = 'admin_change';
                }

                PlanHistory::create([
                    'user_id' => $user->id,
                    'old_plan_id' => $oldPlanId ?: null,
                    'new_plan_id' => $newPlanId ?: null,
                    'action_type' => $actionType,
                    'changed_by' => auth()->id() ?? $user->id,
                    'note' => (auth()->check() && auth()->id() !== $user->id) ? 'Admin update' : 'User update'
                ]);
            }
        });
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class)->withDefault([
            'name' => 'Free Trial',
            'locator_limit' => 5,
        ]);
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    public function planHistories()
    {
        return $this->hasMany(PlanHistory::class)->orderBy('created_at', 'desc');
    }

    public function setting()
    {
        return $this->hasOne(UserSetting::class);
    }
}