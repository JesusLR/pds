<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_TESTER = 'tester';

    public const ROLE_VIEWER = 'viewer';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
        ];
    }

    public function hasRole($roles): bool
    {
        $roles = is_array($roles) ? $roles : [$roles];

        return in_array($this->role, $roles, true);
    }

    public function canAccessSection(string $section): bool
    {
        $permissions = $this->sectionPermissions();

        return in_array('*', $permissions, true) || in_array($section, $permissions, true);
    }

    /**
     * @return list<string>
     */
    public function sectionPermissions(): array
    {
        $roles = self::availableRoles();

        if (! array_key_exists($this->role, $roles)) {
            return ['dashboard', 'profile'];
        }

        return $roles[$this->role]['sections'];
    }

    public function roleLabel(): string
    {
        $roles = self::availableRoles();

        return $roles[$this->role]['label'] ?? ucfirst((string) $this->role);
    }

    /**
     * @return list<string>
     */
    public static function availableSections(): array
    {
        return config('roles.sections', [
            'dashboard',
            'modules',
            'cases',
            'executions',
            'ia',
            'ia.chatbot',
            'ia.prompts',
            'ia.evaluaciones',
            'ia.historial',
            'settings',
            'users',
            'profile',
        ]);
    }

    /**
     * @return array<string, array{label: string, sections: array<int, string>}>
     */
    public static function defaultRoles(): array
    {
        return config('roles.roles', [
            self::ROLE_ADMIN => [
                'label' => 'Administrador',
                'sections' => ['*'],
            ],
            self::ROLE_TESTER => [
                'label' => 'Tester',
                'sections' => ['dashboard', 'modules', 'cases', 'executions', 'profile'],
            ],
            self::ROLE_VIEWER => [
                'label' => 'Visualizador',
                'sections' => ['dashboard', 'executions', 'profile'],
            ],
        ]);
    }

    /**
     * @return array<string, array{label: string, sections: array<int, string>}>
     */
    public static function availableRoles(): array
    {
        if (! Schema::hasTable('roles')) {
            return self::defaultRoles();
        }

        $roles = Role::query()
            ->orderBy('label')
            ->get(['key', 'label', 'sections'])
            ->mapWithKeys(static function (Role $role): array {
                return [
                    $role->key => [
                        'label' => $role->label,
                        'sections' => $role->sections ?? [],
                    ],
                ];
            })
            ->all();

        return $roles !== [] ? $roles : self::defaultRoles();
    }
}
