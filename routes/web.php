<?php
use App\Http\Controllers\Admin\DigitalCardsController;
use App\Http\Controllers\Frontend\CardPublicController;

Route::get('/card/{slug}', [CardPublicController::class, 'show'])->name('card.public.show');
Route::get('/card/{slug}/contact', [CardPublicController::class, 'downloadContact'])->name('card.public.contact');
Route::post('/card/{slug}/lead', [CardPublicController::class, 'storeLead'])->name('card.public.lead');
Route::post('/card/{slug}/click', [CardPublicController::class, 'trackClick'])->name('card.public.click');



Route::redirect('/', '/login');
Route::get('/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }

    return redirect()->route('admin.home');
});
 
Auth::routes();

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::resource('users', 'UsersController');

    // Audit Logs
    Route::resource('audit-logs', 'AuditLogsController', ['except' => ['create', 'store', 'edit', 'update', 'destroy']]);

     Route::delete('digital-cards/destroy', [DigitalCardsController::class, 'massDestroy'])
        ->name('digital-cards.massDestroy');

    Route::delete('card-leads/destroy', [CardLeadsController::class, 'massDestroy'])
        ->name('card-leads.massDestroy');

    Route::delete('card-views/destroy', [CardViewsController::class, 'massDestroy'])
        ->name('card-views.massDestroy');

    Route::delete('card-clicks/destroy', [CardClicksController::class, 'massDestroy'])
        ->name('card-clicks.massDestroy');

        
    Route::resource('digital-cards', DigitalCardsController::class);
    
     Route::resource('card-leads', CardLeadsController::class)->only(['index', 'show', 'destroy']);
    Route::resource('card-views', CardViewsController::class)->only(['index', 'show', 'destroy']);
    Route::resource('card-clicks', CardClicksController::class)->only(['index', 'show', 'destroy']);
});
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});

