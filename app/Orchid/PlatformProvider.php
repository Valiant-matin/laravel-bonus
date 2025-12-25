<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;
use Orchid\Support\Color;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles')
                ->divider(),

            Menu::make('Достижения')
                ->icon('bs.star')
                ->route('platform.achievements.list')
                ->title(__('Приложение telegram')),

            Menu::make('Активности')
                ->icon('bs.lightning')
                ->route('platform.activities.list'),

            Menu::make('Категории товаров')
                ->icon('bs.tags')
                ->route('platform.categories.list'),

            Menu::make('Ранги')
                ->icon('bs.trophy')
                ->route('platform.ranks.list'),

            Menu::make('Товары')
                ->icon('bs.box-seam')
                ->route('platform.products.list'),

            Menu::make('История баллов')
                ->icon('bs.clock-history')
                ->route('platform.user_point_histories.list'),

            Menu::make('Заказы')
                ->icon('bs.bag')
                ->route('platform.orders.list'),

            Menu::make('Текстовые блоки')
                ->icon('bs.file-text')
                ->route('platform.textblocks.list'),

            Menu::make('Пользователи и очки')
                ->icon('bs.people')
                ->route('platform.user_points')
        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
        ];
    }
}
