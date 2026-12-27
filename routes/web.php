<?php

use App\Http\Controllers\Admin\AdminCompanyProfileController;
use App\Http\Controllers\Admin\AdminConsultationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEstimatorPricingController;
use App\Http\Controllers\Admin\AdminPortfolioCategoryController;
use App\Http\Controllers\Admin\AdminPortfolioController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CostEstimatorController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\AIEstimatorController;
use App\Http\Controllers\AIPortfolioController;
use App\Http\Controllers\AIRoomPlannerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// ============================================================
// PUBLIC ROUTES
// ============================================================

// Redirect /dashboard -> /admin/dashboard (untuk Breeze login redirect)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

// Portfolio
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

// Consultation
Route::get('/consultation', [ConsultationController::class, 'create'])->name('consultation.create');
Route::post('/consultation', [ConsultationController::class, 'store'])->name('consultation.store');

// Cost Estimator (SOW Deterministic Engine)
Route::get('/cost-estimator', [CostEstimatorController::class, 'index'])->name('estimator.index');
Route::post('/cost-estimator/calculate', [CostEstimatorController::class, 'calculate'])->name('estimator.calculate');

// AI Smart Cost Estimator (Rate limit 10/min)
Route::get('/ai-estimator', [AIEstimatorController::class, 'index'])->name('ai-estimator.index');
Route::post('/ai-estimator/generate', [AIEstimatorController::class, 'generateEstimate'])
    ->middleware('throttle:10,1')
    ->name('ai-estimator.generate');

// AI Portfolio Search (Hybrid IR, rate limit 60/min untuk klik filter & paginasi)
Route::get('/ai-portfolio', [AIPortfolioController::class, 'index'])
    ->middleware('throttle:60,1')
    ->name('ai-portfolio.index');

// AI Room Planner (Design Thinking & Gaya Studio, Rate limit 10/min)
Route::get('/ai-room-planner', [AIRoomPlannerController::class, 'index'])->name('ai-room-planner.index');
Route::post('/ai-room-planner/plan', [AIRoomPlannerController::class, 'plan'])
    ->middleware('throttle:10,1')
    ->name('ai-room-planner.plan');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Chatbot AI (Rate limit 10/min)
Route::post('/chat', [ChatbotController::class, 'chat'])
    ->middleware('throttle:10,1')
    ->name('chat');

// Automatic Dynamic Content Translation with Cache (ID <-> EN)
Route::post('/translate', [TranslationController::class, 'translate'])
    ->middleware('throttle:60,1')
    ->name('translate');

// ============================================================
// AUTH ROUTES (Breeze)
// ============================================================

require __DIR__ . '/auth.php';

// ============================================================
// ADMIN ROUTES
// ============================================================

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'role'])->group(function () {

    // Dashboard (Semua divisi aktif)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Services CRUD (Admin Utama & Admin Proyek)
    Route::middleware('role:super_admin,admin_proyek')->group(function () {
        Route::resource('services', AdminServiceController::class)->except(['show']);
    });

    // Portfolio Categories & Portfolios CRUD (Admin Utama, Admin Proyek, Marketing)
    Route::middleware('role:super_admin,admin_proyek,marketing')->group(function () {
        Route::resource('portfolio-categories', AdminPortfolioCategoryController::class)
            ->except(['show'])
            ->names([
                'index'   => 'portfolio-categories.index',
                'create'  => 'portfolio-categories.create',
                'store'   => 'portfolio-categories.store',
                'edit'    => 'portfolio-categories.edit',
                'update'  => 'portfolio-categories.update',
                'destroy' => 'portfolio-categories.destroy',
            ]);

        Route::resource('portfolio', AdminPortfolioController::class)->except(['show']);
        Route::get('portfolio/{portfolio}/gallery', [AdminPortfolioController::class, 'gallery'])->name('portfolio.gallery');
        Route::post('portfolio/{portfolio}/gallery', [AdminPortfolioController::class, 'storeGallery'])->name('portfolio.gallery.store');
        Route::delete('portfolio/{portfolio}/images/{image}', [AdminPortfolioController::class, 'destroyImage'])
            ->name('portfolio.gallery.destroy');
    });

    // Consultations (Semua divisi aktif)
    Route::middleware('role:super_admin,admin_proyek,keuangan,marketing')->group(function () {
        Route::get('/consultations', [AdminConsultationController::class, 'index'])->name('consultations.index');
        Route::get('/consultations/{consultation}', [AdminConsultationController::class, 'show'])->name('consultations.show');
        Route::patch('/consultations/{consultation}/status', [AdminConsultationController::class, 'updateStatus'])->name('consultations.update-status');
        Route::delete('/consultations/{consultation}', [AdminConsultationController::class, 'destroy'])->name('consultations.destroy');
    });

    // Testimonials CRUD (Admin Utama & Marketing)
    Route::middleware('role:super_admin,marketing')->group(function () {
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    });

    // Estimator Pricing & Components Management — SOW Engine (Admin Utama & Keuangan)
    Route::middleware('role:super_admin,keuangan')->group(function () {
        Route::get('/estimator', fn () => redirect()->route('admin.estimator-pricing.index'))->name('estimator.index');
        Route::get('/estimator-pricing', [AdminEstimatorPricingController::class, 'index'])->name('estimator-pricing.index');
        Route::get('/estimator-pricing/{service}/edit', [AdminEstimatorPricingController::class, 'edit'])->name('estimator-pricing.edit');
        Route::put('/estimator-pricing/{service}', [AdminEstimatorPricingController::class, 'update'])->name('estimator-pricing.update');
        Route::post('/estimator-pricing/{service}/components', [AdminEstimatorPricingController::class, 'storeComponent'])->name('estimator-pricing.components.store');
        Route::put('/estimator-pricing/{service}/components/{component}', [AdminEstimatorPricingController::class, 'updateComponent'])->name('estimator-pricing.components.update');
        Route::delete('/estimator-pricing/{service}/components/{component}', [AdminEstimatorPricingController::class, 'destroyComponent'])->name('estimator-pricing.components.destroy');
    });

    // Company Profile & Manajemen User (Khusus Admin Utama)
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/company-profile', [AdminCompanyProfileController::class, 'edit'])->name('company-profile.edit');
        Route::put('/company-profile', [AdminCompanyProfileController::class, 'update'])->name('company-profile.update');

        Route::resource('users', AdminUserController::class)->except(['show']);
    });
});
