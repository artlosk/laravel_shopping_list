<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AdminMenuServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('adminlte.menu', function () {
            return $this->buildSidebarMenu();
        });
    }

    public function boot()
    {
    }

    protected function buildSidebarMenu()
    {
        return [
            // Главная
            [
                'text' => 'Главная',
                'route' => 'backend.dashboard',
                'icon' => 'fas fa-home',
                'permissions' => ['access-admin-panel'],
            ],

            // Управление контентом
            [
                'text' => 'Посты',
                'route' => 'backend.posts.index',
                'icon' => 'fas fa-file-alt',
                'label' => \App\Models\Post::count(),
                'label_color' => 'info',
                'permissions' => ['view-posts'],
            ],

            // Управление медиа
            [
                'text' => 'Медиа',
                'route' => 'backend.media.index',
                'icon' => 'fas fa-images',
                'permissions' => ['view-media'],
            ],

            // Управление покупками
            [
                'text' => 'Покупки',
                'icon' => 'fas fa-shopping-cart',
                'permissions' => ['access-admin-panel'],
                'submenu' => [
                    [
                        'text' => 'Списки покупок',
                        'route' => 'backend.worksheets.index',
                        'icon' => 'fas fa-list',
                        'label' => \App\Models\Worksheet::count(),
                        'label_color' => 'primary',
                    ],
                    [
                        'text' => 'Товары',
                        'route' => 'backend.worksheet-items.index',
                        'icon' => 'fas fa-box',
                        'label' => \App\Models\WorksheetItem::count(),
                        'label_color' => 'info',
                    ],
                    [
                        'text' => 'Валюты',
                        'route' => 'backend.currencies.index',
                        'icon' => 'fas fa-coins',
                        'label' => \App\Models\Currency::count(),
                        'label_color' => 'success',
                    ],
                    [
                        'text' => 'Настройки пользователей',
                        'route' => 'backend.user-settings.index',
                        'icon' => 'fas fa-user-cog',
                        'label' => \App\Models\UserSetting::count(),
                        'label_color' => 'warning',
                    ],
                ],
            ],

            // Отчеты
            [
                'text' => 'Отчеты',
                'icon' => 'fas fa-chart-pie',
                'permissions' => ['access-admin-panel'],
                'submenu' => [
                    [
                        'text' => 'Отчет о тратах',
                        'route' => 'backend.reports.expense-report',
                        'icon' => 'fas fa-chart-line',
                    ],
                    [
                        'text' => 'Статистика покупок',
                        'route' => 'backend.reports.purchase-stats',
                        'icon' => 'fas fa-chart-bar',
                    ],
                    [
                        'text' => 'ТОП товаров',
                        'route' => 'backend.reports.top-products',
                        'icon' => 'fas fa-star',
                    ],
                ],
            ],

            // Администрирование (только для админов)
            [
                'text' => 'Администрирование',
                'icon' => 'fas fa-cogs',
                'admin_only' => true,
                'submenu' => [
                    [
                        'text' => 'Роли',
                        'route' => 'backend.roles.index',
                        'icon' => 'fas fa-user-shield',
                        'label' => \Spatie\Permission\Models\Role::count(),
                        'label_color' => 'warning',
                        'permissions' => ['view-roles'],
                    ],
                    [
                        'text' => 'Права доступа',
                        'route' => 'backend.permissions.index',
                        'icon' => 'fas fa-key',
                        'label' => \Spatie\Permission\Models\Permission::count(),
                        'label_color' => 'danger',
                        'permissions' => ['view-permissions'],
                    ],
                    // Управление пользователями
                    [
                        'text' => 'Пользователи',
                        'route' => 'backend.users.index',
                        'icon' => 'fas fa-users',
                        'label' => \App\Models\User::count(),
                        'label_color' => 'success',
                        'permissions' => ['view-users'],
                    ],
                ],
            ],

            // Профиль пользователя
            [
                'text' => 'Профиль',
                'icon' => 'fas fa-user',
                'submenu' => [
                    [
                        'text' => 'Мой профиль',
                        'route' => 'backend.profile',
                        'icon' => 'fas fa-user',
                    ],
                    [
                        'text' => 'Смена пароля',
                        'route' => 'backend.password',
                        'icon' => 'fas fa-lock',
                    ],
                ],
            ],
        ];
    }
}
