<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// User Authentication Routes
Route::prefix('users')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('logout', [AuthController::class, 'logout']);
});

// User Dashboard (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $userId = Auth::id();
        $allComplaints = Complaint::where('userId', $userId)->count();
        $inProcessComplaints = Complaint::where('userId', $userId)->where('status', 'in process')->count();
        $completedComplaints = Complaint::where('userId', $userId)->where('status', 'closed')->count();

        return view('dashboard', compact('allComplaints', 'inProcessComplaints', 'completedComplaints'));
    })->name('dashboard');

    // Complaint Routes
    Route::get('complaints', [App\Http\Controllers\ComplaintController::class, 'index'])->name('user.complaint.index');
    Route::get('complaints/create', [App\Http\Controllers\ComplaintController::class, 'create'])->name('user.complaint.create');
    Route::post('complaints', [App\Http\Controllers\ComplaintController::class, 'store'])->name('user.complaint.store');
    Route::get('complaints/{id}', [App\Http\Controllers\ComplaintController::class, 'show'])->name('user.complaint.show');

    // AJAX Routes for Dropdowns
    Route::post('get-subcategories', [App\Http\Controllers\ComplaintController::class, 'getSubcategories'])->name('get.subcategories');
    Route::post('get-cities', [App\Http\Controllers\ComplaintController::class, 'getCities'])->name('get.cities');
    Route::post('get-areas', [App\Http\Controllers\ComplaintController::class, 'getAreas'])->name('get.areas');

    // Profile Routes
    Route::get('profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('user.profile');
    Route::post('profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('user.profile.update');
    Route::get('change-password', [App\Http\Controllers\ProfileController::class, 'changePassword'])->name('user.change.password');
    Route::post('change-password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('user.change.password.update');
});

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('login', [AdminController::class, 'login']);
    Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::post('logout', [AdminController::class, 'logout']);

    // Admin Dashboard (Protected by custom middleware logic in controller for now)
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Category Routes
    Route::get('category', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.category.index');
    Route::post('category', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('category/edit/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin.category.edit');
    Route::post('category/edit/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.category.update');
    Route::get('category/delete/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.category.delete');

    // SubCategory Routes
    Route::get('subcategory', [App\Http\Controllers\Admin\SubCategoryController::class, 'index'])->name('admin.subcategory.index');
    Route::post('subcategory', [App\Http\Controllers\Admin\SubCategoryController::class, 'store'])->name('admin.subcategory.store');
    Route::get('subcategory/edit/{id}', [App\Http\Controllers\Admin\SubCategoryController::class, 'edit'])->name('admin.subcategory.edit');
    Route::post('subcategory/edit/{id}', [App\Http\Controllers\Admin\SubCategoryController::class, 'update'])->name('admin.subcategory.update');
    Route::get('subcategory/delete/{id}', [App\Http\Controllers\Admin\SubCategoryController::class, 'destroy'])->name('admin.subcategory.delete');

    // Complaint Routes
    Route::get('complaints/search', [App\Http\Controllers\Admin\ComplaintController::class, 'index'])->name('admin.complaint.search');
    Route::get('complaints/not-processed', [App\Http\Controllers\Admin\ComplaintController::class, 'index'])->defaults('status', 'not-processed')->name('admin.complaint.notprocessed');
    Route::get('complaints/in-process', [App\Http\Controllers\Admin\ComplaintController::class, 'index'])->defaults('status', 'in-process')->name('admin.complaint.inprocess');
    Route::get('complaints/closed', [App\Http\Controllers\Admin\ComplaintController::class, 'index'])->defaults('status', 'closed')->name('admin.complaint.closed');
    Route::get('complaints/{id}', [App\Http\Controllers\Admin\ComplaintController::class, 'show'])->name('admin.complaint.show');
    Route::post('complaints/{id}', [App\Http\Controllers\Admin\ComplaintController::class, 'update'])->name('admin.complaint.update');

    // State Routes
    Route::get('state', [App\Http\Controllers\Admin\StateController::class, 'index'])->name('admin.state.index');
    Route::post('state', [App\Http\Controllers\Admin\StateController::class, 'store'])->name('admin.state.store');
    Route::get('state/edit/{id}', [App\Http\Controllers\Admin\StateController::class, 'edit'])->name('admin.state.edit');
    Route::post('state/edit/{id}', [App\Http\Controllers\Admin\StateController::class, 'update'])->name('admin.state.update');
    Route::get('state/delete/{id}', [App\Http\Controllers\Admin\StateController::class, 'destroy'])->name('admin.state.delete');

    // City Routes
    Route::get('city', [App\Http\Controllers\Admin\CityController::class, 'index'])->name('admin.city.index');
    Route::post('city', [App\Http\Controllers\Admin\CityController::class, 'store'])->name('admin.city.store');
    Route::get('city/edit/{id}', [App\Http\Controllers\Admin\CityController::class, 'edit'])->name('admin.city.edit');
    Route::post('city/edit/{id}', [App\Http\Controllers\Admin\CityController::class, 'update'])->name('admin.city.update');
    Route::get('city/delete/{id}', [App\Http\Controllers\Admin\CityController::class, 'destroy'])->name('admin.city.delete');

    // Area Routes
    Route::get('area', [App\Http\Controllers\Admin\AreaController::class, 'index'])->name('admin.area.index');
    Route::post('area', [App\Http\Controllers\Admin\AreaController::class, 'store'])->name('admin.area.store');
    Route::get('area/edit/{id}', [App\Http\Controllers\Admin\AreaController::class, 'edit'])->name('admin.area.edit');
    Route::post('area/edit/{id}', [App\Http\Controllers\Admin\AreaController::class, 'update'])->name('admin.area.update');
    Route::get('area/delete/{id}', [App\Http\Controllers\Admin\AreaController::class, 'destroy'])->name('admin.area.delete');

    // User Profile Route
    Route::get('user/{id}', [App\Http\Controllers\Admin\ComplaintController::class, 'userProfile'])->name('admin.user.show');

    // User Log Route
    Route::get('user-logs', [App\Http\Controllers\Admin\UserLogController::class, 'index'])->name('admin.userlog.index');

    // Admin Change Password
    Route::get('change-password', [AdminController::class, 'changePassword'])->name('admin.change.password');
    Route::post('change-password', [AdminController::class, 'updatePassword'])->name('admin.change.password.update');

    // Manage Users Routes
    Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('users/delete/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.delete');
});
