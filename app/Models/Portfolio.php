<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'portfolio_category_id',
        'title',
        'title_en',
        'slug',
        'client_name',
        'hide_client_name',
        'location',
        'project_type',
        'room_type',
        'design_style',
        'description',
        'description_en',
        'year',
        'main_image',
        'status',
        'embedding_vector',
    ];

    protected $hidden = [
        'embedding_vector',
    ];

    protected $casts = [
        'hide_client_name' => 'boolean',
        'embedding_vector' => 'array',
    ];

    /**
     * Kembalikan judul portofolio sesuai bahasa aktif (fallback ke bahasa default jika kosong).
     */
    public function localizedTitle(?string $locale = null): string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en' && is_string($this->title_en) && trim($this->title_en) !== '') {
            return $this->title_en;
        }

        return (string) $this->title;
    }

    /**
     * Kembalikan deskripsi portofolio sesuai bahasa aktif (fallback ke bahasa default jika kosong).
     */
    public function localizedDescription(?string $locale = null): ?string
    {
        $lang = $locale ?? app()->getLocale();
        if ($lang === 'en' && is_string($this->description_en) && trim($this->description_en) !== '') {
            return $this->description_en;
        }

        return $this->description;
    }

    /**
     * Gabungkan metadata tekstual portofolio (ID + EN) untuk ekstraksi embedding & pencarian semantik.
     */
    public function buildSearchableText(): string
    {
        $parts = array_filter([
            $this->title,
            $this->title_en,
            optional($this->category)->name,
            $this->design_style,
            $this->room_type,
            $this->project_type,
            $this->location,
            $this->description,
            $this->description_en,
        ], fn ($value) => is_string($value) && trim($value) !== '');

        return implode(' ', $parts);
    }

    /**
     * Otomatis sertakan atribut ini ke JSON / API.
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * Nama klien untuk tampilan publik: null jika kosong, atau disensor '***' jika privasi NDA diaktifkan.
     */
    public function getPublicClientNameAttribute(): ?string
    {
        $name = trim((string) ($this->client_name ?? ''));
        if ($name === '') {
            return null;
        }

        return $this->hide_client_name ? '***' : $name;
    }
    protected static function booted(): void
    {
        static::creating(function (Portfolio $portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->title) . '-' . rand(1000, 9999);
            }
        });

        static::updating(function (Portfolio $portfolio) {
            if ($portfolio->isDirty('title') && !$portfolio->isDirty('slug')) {
                $portfolio->slug = Str::slug($portfolio->title) . '-' . rand(1000, 9999);
            }
        });
    }

    /**
     * Relasi: portofolio belongs to kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
    }

    /**
     * Relasi: portofolio punya banyak gambar galeri.
     */
    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'portfolio_id');
    }

    /**
     * Scope: hanya portofolio yang dipublikasi.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Accessor: URL gambar utama (Storage disk public atau fallback aset berkualitas).
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->main_image) {
            if (str_starts_with($this->main_image, 'http://') || str_starts_with($this->main_image, 'https://')) {
                return $this->main_image;
            }

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->main_image)) {
                return asset('storage/' . ltrim($this->main_image, '/'));
            }

            $cleanPath = ltrim($this->main_image, '/');
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
        }

        return $this->getThemeFallbackImage();
    }

    /**
     * Dapatkan URL fallback gambar lokal berdasarkan tema ruangan (room_type) atau kategori.
     */
    public function getThemeFallbackImage(): string
    {
        $room = strtolower((string) $this->room_type);
        $category = strtolower((string) ($this->category?->slug ?? ''));

        if (str_contains($room, 'kitchen') || str_contains($room, 'dapur')) {
            return asset('images/dummy/kitchen.jpg');
        }
        if (str_contains($room, 'bed') || str_contains($room, 'tidur')) {
            return asset('images/dummy/bedroom.jpg');
        }
        if (str_contains($room, 'office') || str_contains($room, 'kantor') || str_contains($room, 'work')) {
            return asset('images/dummy/office.jpg');
        }
        if (str_contains($room, 'cafe') || str_contains($room, 'kafe') || str_contains($room, 'f&b') || str_contains($category, 'fb')) {
            return asset('images/dummy/cafe.jpg');
        }
        if (str_contains($room, 'bath') || str_contains($room, 'mandi') || str_contains($room, 'toilet') || str_contains($room, 'restroom')) {
            return asset('images/dummy/bathroom.jpg');
        }
        if (str_contains($room, 'living') || str_contains($room, 'keluarga') || str_contains($room, 'tamu')) {
            return asset('images/dummy/living.jpg');
        }
        if (str_contains($category, 'booth') || str_contains($room, 'booth')) {
            return asset('images/dummy/booth.jpg');
        }
        if (str_contains($category, 'apartment') || str_contains($room, 'studio') || str_contains($room, 'condo')) {
            return asset('images/dummy/apartment.jpg');
        }

        return asset('images/dummy/default.jpg');
    }

    /**
     * Dapatkan daftar gambar untuk galeri detail proyek (termasuk fallback jika belum ada galeri foto).
     */
    public function getGalleryImages(): array
    {
        if ($this->images && $this->images->count() > 0) {
            return $this->images->map(fn($img) => [
                'url' => $img->image_url,
                'caption' => $img->caption ?: $this->title,
            ])->toArray();
        }

        $room = strtolower((string) $this->room_type);
        $category = strtolower((string) ($this->category?->slug ?? ''));

        $gallery = [
            ['url' => $this->image_url, 'caption' => $this->title . ' - Tampilan Utama'],
        ];

        if (str_contains($room, 'kitchen') || str_contains($room, 'dapur')) {
            $gallery[] = ['url' => asset('assets/images/p-landed-04.jpg'), 'caption' => 'Detail Kitchen Cabinet & Island'];
            $gallery[] = ['url' => asset('assets/images/p-landed-03.jpg'), 'caption' => 'Breakfast Bar & Ambient Lighting'];
        } elseif (str_contains($room, 'bed') || str_contains($room, 'tidur')) {
            $gallery[] = ['url' => asset('assets/images/p-landed-02.jpg'), 'caption' => 'Master Wardrobe & Warm Lighting'];
            $gallery[] = ['url' => asset('assets/images/toc-bedroom.jpg'), 'caption' => 'Bed Headboard & Slat Panel'];
        } elseif (str_contains($room, 'office') || str_contains($room, 'kantor') || str_contains($room, 'work')) {
            $gallery[] = ['url' => asset('assets/images/p-office-01.jpg'), 'caption' => 'Area Resepsionis & Ruang Tunggu'];
            $gallery[] = ['url' => asset('assets/images/p-office-03.jpg'), 'caption' => 'Workstation & Ruang Kolaborasi'];
        } elseif (str_contains($room, 'cafe') || str_contains($room, 'kafe') || str_contains($category, 'fb')) {
            $gallery[] = ['url' => asset('assets/images/p-fnb-02.jpg'), 'caption' => 'Dining Seating & Bar Counter'];
            $gallery[] = ['url' => asset('assets/images/p-fnb-03.jpg'), 'caption' => 'Detail Material & Industrial Lighting'];
        } elseif (str_contains($room, 'bath') || str_contains($room, 'mandi')) {
            $gallery[] = ['url' => asset('assets/images/statement.jpg'), 'caption' => 'Vanity Table & Wall Texture'];
            $gallery[] = ['url' => asset('assets/images/service-03.jpg'), 'caption' => 'Sanitary Fixtures & Lighting'];
        } elseif (str_contains($category, 'booth') || str_contains($room, 'booth')) {
            $gallery[] = ['url' => asset('assets/images/p-booth-02.jpg'), 'caption' => 'Exhibition Display & Branding'];
            $gallery[] = ['url' => asset('assets/images/p-booth-01.jpg'), 'caption' => 'Lighting & Modular Structure'];
        } elseif (str_contains($category, 'apartment')) {
            $gallery[] = ['url' => asset('assets/images/p-apartment-02.jpg'), 'caption' => 'Living Area & Compact Layout'];
            $gallery[] = ['url' => asset('assets/images/p-apartment-03.jpg'), 'caption' => 'Master Bedroom & Wardrobe'];
        } else {
            $gallery[] = ['url' => asset('assets/images/service-01.jpg'), 'caption' => 'Detail Ruang Tamu & Partisi'];
            $gallery[] = ['url' => asset('assets/images/hero-living.jpg'), 'caption' => 'Tata Ruang & Furnitur Kustom'];
        }

        return $gallery;
    }

    /**
     * Helper untuk mengambil gambar hero header dari database (dengan fallback).
     */
    public static function getHeaderImage(?string $keyword = null): string
    {
        $query = static::query();

        if ($keyword) {
            $matched = (clone $query)->where(function ($q) use ($keyword) {
                $q->where('slug', 'like', "%{$keyword}%")
                    ->orWhere('title', 'like', "%{$keyword}%")
                    ->orWhere('room_type', 'like', "%{$keyword}%")
                    ->orWhere('project_type', 'like', "%{$keyword}%");
            })->first();

            if ($matched) {
                return $matched->image_url;
            }
        }

        $any = $query->first();
        if ($any) {
            return $any->image_url;
        }

        return asset('assets/images/hero-living.jpg');
    }
}
