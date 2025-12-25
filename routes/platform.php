<?php

declare(strict_types=1);

use App\Orchid\Screens\AchievementEditScreen;
use App\Orchid\Screens\AchievementListScreen;
use App\Orchid\Screens\BasketEditScreen;
use App\Orchid\Screens\BasketListScreen;
use App\Orchid\Screens\CategoryEditScreen;
use App\Orchid\Screens\CategoryListScreen;
use App\Orchid\Screens\PlatformScreen;
use App\Orchid\Screens\ProductsEditScreen;
use App\Orchid\Screens\ProductsListScreen;
use App\Orchid\Screens\RanksEditScreen;
use App\Orchid\Screens\RanksListScreen;
use App\Orchid\Screens\Role\RoleEditScreen;
use App\Orchid\Screens\Role\RoleListScreen;
use App\Orchid\Screens\TextBlock\TextBlockEditScreen;
use App\Orchid\Screens\TextBlock\TextBlockListScreen;
use App\Orchid\Screens\User\UserEditScreen;
use App\Orchid\Screens\User\UserListScreen;
use App\Orchid\Screens\User\UserProfileScreen;
use App\Orchid\Screens\UserPoints\UserPointHistoryEditScreen;
use App\Orchid\Screens\UserPoints\UserPointHistoryListScreen;
use App\Orchid\Screens\UserPointsScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;




/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the need "dashboard" middleware group. Now create something great!
|
*/

// Main
Route::screen('/main', UserPointHistoryListScreen::class)
    ->name('platform.main');

// Platform > Profile
Route::screen('profile', UserProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Profile'), route('platform.profile')));

// Platform > System > Users > User
Route::screen('users/{user}/edit', UserEditScreen::class)
    ->name('platform.systems.users.edit')
    ->breadcrumbs(fn (Trail $trail, $user) => $trail
        ->parent('platform.systems.users')
        ->push($user->name, route('platform.systems.users.edit', $user)));

// Platform > System > Users > Create
Route::screen('users/create', UserEditScreen::class)
    ->name('platform.systems.users.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.users')
        ->push(__('Create'), route('platform.systems.users.create')));

// Platform > System > Users
Route::screen('users', UserListScreen::class)
    ->name('platform.systems.users')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Users'), route('platform.systems.users')));

// Platform > System > Roles > Role
Route::screen('roles/{role}/edit', RoleEditScreen::class)
    ->name('platform.systems.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) => $trail
        ->parent('platform.systems.roles')
        ->push($role->name, route('platform.systems.roles.edit', $role)));

// Platform > System > Roles > Create
Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.systems.roles.create')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.systems.roles')
        ->push(__('Create'), route('platform.systems.roles.create')));

// Platform > System > Roles
Route::screen('roles', RoleListScreen::class)
    ->name('platform.systems.roles')
    ->breadcrumbs(fn (Trail $trail) => $trail
        ->parent('platform.index')
        ->push(__('Roles'), route('platform.systems.roles')));

Route::screen('achievements', AchievementListScreen::class)
    ->name('platform.achievements.list');

Route::screen('achievements/create', AchievementEditScreen::class)
    ->name('platform.achievements.create');

Route::screen('achievements/{achievement?}', AchievementEditScreen::class)
    ->name('platform.achievements.edit');

Route::group(['prefix' => 'activities', 'as' => 'platform.activities.'], function () {
    Route::screen('/', ActivitiesListScreen::class)
        ->name('list');
    Route::screen('/create', ActivitiesEditScreen::class)
        ->name('create');
    Route::screen('/{activities?}', ActivitiesEditScreen::class)
        ->name('edit');
});

// Route::screen('basket_log', BasketListScreen::class)
//     ->name('platform.basket_log.list');

// Route::screen('basket_log/create', BasketEditScreen::class)
//     ->name('platform.basket_log.create');

// Route::screen('basket_log/{basket_log?}', BasketEditScreen::class)
//     ->name('platform.basket_log.edit');

Route::screen('categories', CategoryListScreen::class)
    ->name('platform.categories.list');

Route::screen('categories/create', CategoryEditScreen::class)
    ->name('platform.categories.create');

Route::screen('categories/{categories?}', CategoryEditScreen::class)
    ->name('platform.categories.edit');

Route::screen('ranks', RanksListScreen::class)
    ->name('platform.ranks.list');

Route::screen('ranks/create', RanksEditScreen::class)
    ->name('platform.ranks.create');

Route::screen('ranks/{ranks?}', RanksEditScreen::class)
    ->name('platform.ranks.edit');

Route::screen('products', ProductsListScreen::class)
    ->name('platform.products.list');

Route::screen('products/create', ProductsEditScreen::class)
    ->name('platform.products.create');

Route::screen('products/{product?}', ProductsEditScreen::class)
    ->name('platform.products.edit');

Route::screen('user-point-histories', UserPointHistoryListScreen::class)
    ->name('platform.user_point_histories.list');

Route::screen('user-point-histories/create', UserPointHistoryEditScreen::class)
    ->name('platform.user_point_histories.create');

Route::screen('orders', \App\Orchid\Screens\OrdersListScreen::class)
    ->name('platform.orders.list');

Route::screen('orders/create', \App\Orchid\Screens\OrdersEditScreen::class)
    ->name('platform.orders.create');

Route::screen('orders/{order?}', \App\Orchid\Screens\OrdersEditScreen::class)
    ->name('platform.orders.edit');

Route::screen('textblocks', TextBlockListScreen::class)
    ->name('platform.textblocks.list');

Route::screen('textblocks/create', TextBlockEditScreen::class)
    ->name('platform.textblocks.create');

Route::screen('textblocks/{textBlock}/edit', TextBlockEditScreen::class)
    ->name('platform.textblocks.edit');

Route::screen('user-points', UserPointsScreen::class)
    ->name('platform.user_points');
