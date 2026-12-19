<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Branding defaults
    |--------------------------------------------------------------------------
    |
    | These values are used as fallbacks when a value has not been saved from
    | the in-app settings page. Every brand value can be overridden with an
    | environment variable so the kit can be re-branded without editing code.
    |
    */

    'name' => env('LODHIXA_NAME', 'Lodhixa AdminKit'),

    'tagline' => env('LODHIXA_TAGLINE', 'Your foundation for building better applications.'),

    'url' => env('LODHIXA_URL', env('APP_URL', 'http://localhost')),

    'website' => env('LODHIXA_WEBSITE', 'https://lodhixa.com'),

    'support_email' => env('LODHIXA_SUPPORT_EMAIL', 'support@lodhixa.com'),

    'primary_color' => env('LODHIXA_PRIMARY_COLOR', '#4f46e5'),

    'secondary_color' => env('LODHIXA_SECONDARY_COLOR', '#0ea5e9'),

    'footer_text' => env('LODHIXA_FOOTER_TEXT', 'Powered by Lodhixa AdminKit'),

    'footer_url' => env('LODHIXA_FOOTER_URL', 'https://lodhixa.com'),

    'default_theme' => env('LODHIXA_DEFAULT_THEME', 'system'),

    'date_format' => env('LODHIXA_DATE_FORMAT', 'M j, Y'),

    /*
    |--------------------------------------------------------------------------
    | Super administrator role
    |--------------------------------------------------------------------------
    |
    | The role with this name receives a permission bypass through the gate
    | while destructive safeguards (such as protecting the last super
    | administrator) remain enforced inside policies.
    |
    */

    'super_admin_role' => 'Super Admin',

    /*
    |--------------------------------------------------------------------------
    | Permission catalogue
    |--------------------------------------------------------------------------
    |
    | Grouped permissions seeded into the database. Names use the
    | "group.action" convention so navigation and role screens can group them
    | automatically without an extra database column.
    |
    */

    'permissions' => [
        'Dashboard' => [
            'dashboard.view' => 'View dashboard',
        ],
        'Users' => [
            'users.view' => 'View users',
            'users.create' => 'Create users',
            'users.update' => 'Update users',
            'users.delete' => 'Delete users',
        ],
        'Roles' => [
            'roles.view' => 'View roles',
            'roles.create' => 'Create roles',
            'roles.update' => 'Update roles',
            'roles.delete' => 'Delete roles',
        ],
        'Permissions' => [
            'permissions.view' => 'View permissions',
            'permissions.create' => 'Create permissions',
            'permissions.update' => 'Update permissions',
            'permissions.delete' => 'Delete permissions',
        ],
        'Settings' => [
            'settings.view' => 'View settings',
            'settings.update' => 'Update settings',
        ],
        'Activity Logs' => [
            'activity_logs.view' => 'View activity logs',
        ],
        'Blog' => [
            'posts.view' => 'View posts',
            'posts.create' => 'Create posts',
            'posts.update' => 'Update posts',
            'posts.delete' => 'Delete posts',
            'posts.publish' => 'Publish posts',
            'categories.view' => 'View categories',
            'categories.create' => 'Create categories',
            'categories.update' => 'Update categories',
            'categories.delete' => 'Delete categories',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default roles
    |--------------------------------------------------------------------------
    |
    | "*" grants every permission. Wildcards such as "users.*" expand to all
    | permissions in that group. Roles are seeded once and can be edited from
    | the role management screen afterwards.
    |
    */

    'roles' => [
        'Super Admin' => ['*'],
        'Admin' => [
            'dashboard.view',
            'users.*',
            'roles.*',
            'permissions.view',
            'settings.*',
            'activity_logs.view',
            'posts.*',
            'categories.*',
        ],
        'Manager' => [
            'dashboard.view',
            'users.view',
            'users.create',
            'users.update',
            'roles.view',
            'activity_logs.view',
            'posts.*',
            'categories.*',
        ],
        'Editor' => [
            'dashboard.view',
            'posts.view',
            'posts.create',
            'posts.update',
            'posts.publish',
            'categories.view',
            'categories.create',
            'categories.update',
        ],
        'User' => [
            'dashboard.view',
        ],
    ],

];
