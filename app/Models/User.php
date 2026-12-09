<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PROJECT_MANAGER = 'project_manager';
    public const ROLE_USER = 'user';
    public const ROLE_APPROVER = 'approver';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_PROJECT_MANAGER,
        self::ROLE_USER,
        self::ROLE_APPROVER,
    ];

    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_PROJECT_MANAGER => 'Project Manager',
        self::ROLE_USER => 'User',
        self::ROLE_APPROVER => 'Approver',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];
    public function projects(){
        return $this -> hasMany(Project::class);
    }
    public function tasks(){
        return $this -> hasMany(Task::class);
    }
    public function assignedTasks(){
        return $this -> hasMany(Task::class, 'assigned_to');
    }
    /** Tasks this user owns or has been assigned. */
    public function relatedTasks(){
        return Task::query()->where(function ($query) {
            $query->where('user_id', $this->id)
                ->orWhere('assigned_to', $this->id);
        });
    }

    /** Role used everywhere; an empty or old/unknown role counts as "user". */
    public function getRoleKeyAttribute(): string
    {
        return in_array($this->role, self::ROLES, true) ? $this->role : self::ROLE_USER;
    }


        /** Projects this person is allowed to see. */
    public function visibleProjects()
    {
        if ($this->isAdmin()) {
            return Project::query();
        }

        return Project::where(function ($query) {
            $query->where('user_id', $this->id)
                ->orWhereHas('members', fn ($member) => $member->where('users.id', $this->id));
        });
    }

    public function canAccessProject(Project $project): bool
    {
        return $this->isAdmin()
            || (int) $project->user_id === (int) $this->id
            || $project->members()->where('users.id', $this->id)->exists();
    }

    /** Admin, the creator, or an assigned project manager. */
    public function canManageProject(Project $project): bool
    {
        if ($this->isAdmin() || (int) $project->user_id === (int) $this->id) {
            return true;
        }

        return $this->hasRole(self::ROLE_PROJECT_MANAGER)
            && $project->members()->where('users.id', $this->id)->exists();
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role_key];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role_key, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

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
        ];
    }
}
