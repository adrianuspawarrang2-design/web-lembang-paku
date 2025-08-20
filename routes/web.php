<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\GovernmentController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\SuperAdmin\GalleryController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\PopulationDataController;
use App\Http\Controllers\SuperAdmin\HamletDataController;
use App\Http\Controllers\SuperAdmin\VillageEventController;
use App\Http\Controllers\SuperAdmin\VillageProgramController;
use App\Http\Controllers\SuperAdmin\VillageServiceController;
use App\Http\Controllers\Admin\PopulationDataDetailController;
use App\Http\Controllers\SuperAdmin\VillageStrategyController;
use App\Http\Controllers\SuperAdmin\DashboardSuperAdminController;
use App\Http\Controllers\SuperAdmin\GovernmentStructureController;
use App\Http\Controllers\SuperAdmin\ManageVillageProfileController;
use App\Http\Controllers\SuperAdmin\GovernmentSubStructureController;
use App\Http\Controllers\ExportPdfController;
use App\Http\Controllers\Admin\ExportPdfAdminController;

Route::get('/', [LandingPageController::class, 'index']);
Route::get('/load-more-activities', [LandingPageController::class, 'loadMoreActivities']);
Route::get('/load-more-programs', [LandingPageController::class, 'loadMorePrograms']);
Route::get('/galleries', [LandingPageController::class, 'gallery'])->name('gallery');

Route::get('/government-structure', [GovernmentController::class, 'index'])->name('government_structure.index');
Route::get('/government-structure/{structure}', [GovernmentController::class, 'detail'])->name('government_structure.detail');

Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/service-request', [ServiceRequestController::class, 'index'])->name('service.index');
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service.store');

Route::middleware('auth')->group(function () {
    Route::get('/super-admin/dashboard', [DashboardSuperAdminController::class, 'index'])->name('super_admin.dashboard');
    Route::get('/super-admin/resident-detail/{id}', [DashboardSuperAdminController::class, 'detail'])->name('super_admin.detail');
    Route::get('/super-admin/resident-move', [DashboardSuperAdminController::class, 'residentMove'])->name('super_admin.resident_move');
    Route::get('/super-admin/resident-death', [DashboardSuperAdminController::class, 'residentDeath'])->name('super_admin.resident_death');
    Route::post('/super-admin/resident/{id}/move', [DashboardSuperAdminController::class, 'moveResident'])
        ->name('super_admin.resident.move');
    Route::post('/super-admin/resident/{id}/deceased', [DashboardSuperAdminController::class, 'markDeceased'])
        ->name('super_admin.resident.deceased');

    Route::get('/super-admin/manage-village-profile', [ManageVillageProfileController::class, 'index'])->name('super_admin.manage_village_profile.index');
    Route::get('/super-admin/manage-village-profile/{id}/edit', [ManageVillageProfileController::class, 'edit'])->name('super_admin.manage_village_profile.edit');
    Route::post('/super-admin/manage-village-profile', [ManageVillageProfileController::class, 'store'])->name('super_admin.manage_village_profile.store');
    Route::put('/super-admin/manage-village-profile/{id}', [ManageVillageProfileController::class, 'update'])->name('super_admin.manage_village_profile.update');

    Route::get('/super-admin/government-structure', [GovernmentStructureController::class, 'index'])->name('super_admin.government_structure.index');
    Route::get('/super-admin/government-structure/create', [GovernmentStructureController::class, 'create'])->name('super_admin.government_structure.create');
    Route::post('/super-admin/government-structure', [GovernmentStructureController::class, 'store'])->name('super_admin.government_structure.store');
    Route::get('/super-admin/government-structure/{id}/edit', [GovernmentStructureController::class, 'edit'])->name('super_admin.government_structure.edit');
    Route::put('/super-admin/government-structure/{id}', [GovernmentStructureController::class, 'update'])->name('super_admin.government_structure.update');
    Route::delete('/super-admin/government-structure/{id}', [GovernmentStructureController::class, 'destroy'])->name('super_admin.government_structure.destroy');

    Route::get('/super-admin/government-structure/{id}/sub-structure', [GovernmentSubStructureController::class, 'index'])->name('super_admin.government_sub_structure.index');
    Route::get('/super-admin/government-structure/{structure}/sub-structure/create', [GovernmentSubStructureController::class, 'create'])
        ->name('super_admin.government_sub_structure.create');
    Route::post('/super-admin/government-structure/{structure}/sub-structure', [GovernmentSubStructureController::class, 'store'])
        ->name('super_admin.government_sub_structure.store');
    Route::get('/super-admin/government-sub-structure/{sub_structure}/edit', [GovernmentSubStructureController::class, 'edit'])
        ->name('super_admin.government_sub_structure.edit');
    Route::put('/super-admin/government-sub-structure/{sub_structure}', [GovernmentSubStructureController::class, 'update'])
        ->name('super_admin.government_sub_structure.update');
    Route::delete('/super-admin/government-sub-structure/{sub_structure}', [GovernmentSubStructureController::class, 'destroy'])
        ->name('super_admin.government_sub_structure.destroy');

    Route::get('/super-admin/gallery', [GalleryController::class, 'index'])->name('super_admin.gallery_index');
    Route::get('/super-admin/gallery/create', [GalleryController::class, 'create'])->name('super_admin.gallery_create');
    Route::post('/super-admin/gallery', [GalleryController::class, 'store'])->name('super_admin.gallery_store');
    Route::get('/super-admin/gallery/{id}/edit', [GalleryController::class, 'edit'])->name('super_admin.gallery_edit');
    Route::put('/super-admin/gallery/{id}', [GalleryController::class, 'update'])->name('super_admin.gallery_update');
    Route::delete('/super-admin/gallery/{id}', [GalleryController::class, 'destroy'])->name('super_admin.gallery_destroy');

    Route::get('/super-admin/village-event', [VillageEventController::class, 'index'])->name('super_admin.village_event.index');
    Route::get('/super-admin/village-event/create', [VillageEventController::class, 'create'])->name('super_admin.village_event.create');
    Route::post('/super-admin/village-event/store', [VillageEventController::class, 'store'])->name('super_admin.village_event.store');
    Route::get('/super-admin/village-event/edit/{id}', [VillageEventController::class, 'edit'])->name('super_admin.village_event.edit');
    Route::put('/super-admin/village-event/{id}', [VillageEventController::class, 'update'])->name('super_admin.village_event.update');
    Route::delete('/super-admin/village-event/{id}', [VillageEventController::class, 'destroy'])->name('super_admin.village_event.destroy');

    Route::get('/super-admin/village-strategy', [VillageStrategyController::class, 'index'])->name('super_admin.village_strategy.index');
    Route::get('/super-admin/village-strategy/create', [VillageStrategyController::class, 'create'])->name('super_admin.village_strategy.create');
    Route::post('/super-admin/village-strategy/store', [VillageStrategyController::class, 'store'])->name('super_admin.village_strategy.store');
    Route::get('/super-admin/village-strategy/edit/{id}', [VillageStrategyController::class, 'edit'])->name('super_admin.village_strategy.edit');
    Route::put('/super-admin/village-strategy/{id}', [VillageStrategyController::class, 'update'])->name('super_admin.village_strategy.update');
    Route::delete('/super-admin/village-strategy/{id}', [VillageStrategyController::class, 'destroy'])->name('super_admin.village_strategy.destroy');

    Route::get('/super-admin/village-program', [VillageProgramController::class, 'index'])->name('super_admin.village_program.index');
    Route::get('/super-admin/village-program/create', [VillageProgramController::class, 'create'])->name('super_admin.village_program.create');
    Route::post('/super-admin/village-program/store', [VillageProgramController::class, 'store'])->name('super_admin.village_program.store');
    Route::get('/super-admin/village-program/edit/{id}', [VillageProgramController::class, 'edit'])->name('super_admin.village_program.edit');
    Route::put('/super-admin/village-program/{id}', [VillageProgramController::class, 'update'])->name('super_admin.village_program.update');
    Route::delete('/super-admin/village-program/{id}', [VillageProgramController::class, 'destroy'])->name('super_admin.village_program.destroy');

    Route::get('/super-admin/hamlet-data', [HamletDataController::class, 'index'])->name('super_admin.hamlet_data.index');
    Route::get('/super-admin/hamlet-data/create', [HamletDataController::class, 'create'])->name('super_admin.hamlet_data.create');
    Route::post('/super-admin/hamlet-data/store', [HamletDataController::class, 'store'])->name('super_admin.hamlet_data.store');
    Route::get('/super-admin/hamlet-data/edit/{id}', [HamletDataController::class, 'edit'])->name('super_admin.hamlet_data.edit');
    Route::put('/super-admin/hamlet-data/{id}', [HamletDataController::class, 'update'])->name('super_admin.hamlet_data.update');
    Route::delete('/super-admin/hamlet-data/{id}', [HamletDataController::class, 'destroy'])->name('super_admin.hamlet_data.destroy');

    Route::get('/super-admin/services', [VillageServiceController::class, 'index'])->name('super_admin.service.index');
    Route::get('/super-admin/services/approve-list', [VillageServiceController::class, 'showApprove'])->name('super_admin.service.show_approve');
    Route::get('/super-admin/services/reject-list', [VillageServiceController::class, 'showReject'])->name('super_admin.service.show_reject');
    Route::get('/super-admin/services/{service}', [VillageServiceController::class, 'show'])->name('super_admin.service.show');
    Route::put('/super-admin/{service}/approve', [VillageServiceController::class, 'approve'])->name('super_admin.service.approve');
    Route::put('/super-admin/{service}/reject', [VillageServiceController::class, 'reject'])->name('super_admin.service.reject');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/population-data', [PopulationDataController::class, 'index'])->name('admin.population_data.index');
    Route::post('/admin/population-data/store', [PopulationDataController::class, 'store'])->name('admin.population_data.store');
    Route::put('/admin/population-data/{household}', [PopulationDataController::class, 'update'])->name('admin.population_data.update');
    Route::delete('/admin/population-data/{id}', [PopulationDataController::class, 'destroy'])->name('admin.population_data.destroy');

    Route::get('/admin/population-data-detail/{household}', [PopulationDataDetailController::class, 'index'])->name('admin.population_data_detail.index');
    Route::post('/admin/population-data-detail/{household}/store', [PopulationDataDetailController::class, 'store'])->name('admin.population_data_detail.store');
    Route::put('/admin/population-data-detail/{resident}', [PopulationDataDetailController::class, 'update'])->name('admin.population_data_detail.update');
    Route::delete('/admin/population-data-detail/{id}', [PopulationDataDetailController::class, 'destroy'])->name('admin.population_data_detail.destroy');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔹 Untuk Super Admin
Route::middleware(['auth'])->group(function () {
    Route::get('/super-admin/export-penduduk', [ExportPdfController::class, 'exportPenduduk'])
        ->name('super_admin.export_penduduk');
});

// 🔹 Untuk Admin
Route::middleware(['auth'])->group(function () {
    // Dashboard Admin
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');

    // Export PDF Admin
    Route::get('/admin/export-penduduk', [ExportPdfAdminController::class, 'exportPenduduk'])
        ->name('admin.export.penduduk');
});


require __DIR__.'/auth.php';
