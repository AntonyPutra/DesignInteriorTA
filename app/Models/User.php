<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN  = 'super_admin';
    public const ROLE_ADMIN_PROYEK = 'admin_proyek';
    public const ROLE_KEUANGAN     = 'keuangan';
    public const ROLE_MARKETING    = 'marketing';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => [
            'label'       => 'Admin Utama',
            'description' => 'Akses penuh ke seluruh modul, pengaturan perusahaan, & manajemen pengguna.',
            'badge'       => 'admin-badge-accent',
            'modules'     => ['dashboard', 'services', 'portfolio', 'consultations', 'testimonials', 'estimator', 'company_profile', 'users'],
        ],
        self::ROLE_ADMIN_PROYEK => [
            'label'       => 'Admin Proyek',
            'description' => 'Mengelola layanan interior, portofolio proyek, kategori, dan konsultasi masuk.',
            'badge'       => 'admin-badge-purple',
            'modules'     => ['dashboard', 'services', 'portfolio', 'consultations'],
        ],
        self::ROLE_KEUANGAN => [
            'label'       => 'Divisi Keuangan',
            'description' => 'Mengelola tarif dasar estimator, grade material, add-on harga, dan memantau prospek.',
            'badge'       => 'admin-badge-warning',
            'modules'     => ['dashboard', 'estimator', 'consultations'],
        ],
        self::ROLE_MARKETING => [
            'label'       => 'Divisi Marketing',
            'description' => 'Mengelola portofolio karya, testimoni klien, dan follow-up prospek konsultasi.',
            'badge'       => 'admin-badge-success',
            'modules'     => ['dashboard', 'portfolio', 'consultations', 'testimonials'],
        ],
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
        'role',
        'is_active',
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
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function roleLabel(): string
    {
        $role = $this->role ?: self::ROLE_SUPER_ADMIN;
        return self::ROLES[$role]['label'] ?? 'Admin Utama';
    }

    public function roleBadgeClass(): string
    {
        $role = $this->role ?: self::ROLE_SUPER_ADMIN;
        return self::ROLES[$role]['badge'] ?? 'admin-badge-neutral';
    }

    public function hasRole(string ...$roles): bool
    {
        $current = $this->role ?: self::ROLE_SUPER_ADMIN;
        return in_array($current, $roles, true);
    }

    public function canAccessModule(string $module): bool
    {
        $role = $this->role ?: self::ROLE_SUPER_ADMIN;
        $modules = self::ROLES[$role]['modules'] ?? [];
        return in_array($module, $modules, true);
    }
}
