<?php

namespace App\Classes;


use Illuminate\Support\Collection;

enum Abilities: string
{

    //module admin abilities
    case MODULE_ADMINS_INDEX = 'module admins index';
    case MODULE_ADMINS_CREATE = 'module admins create';
    case MODULE_ADMINS_UPDATE = 'module admins update';
    case MODULE_ADMINS_DELETE = 'module admins delete';
    case MODULE_ADMINS_VIEW_PROFILE = 'module admins view profile';

    // module client abilities
    case MODULE_CLIENT_INDEX = 'module client index';



    //module role abilities
    case MODULE_ROLE_INDEX = 'module role index';
    case MODULE_ROLE_CREATE = 'module role create';
    case MODULE_ROLE_UPDATE = 'module role update';
    case MODULE_ROLE_DELETE = 'module role delete';
    case MODULE_ROLE_VIEW_PROFILE = 'module role view profile';
    case MODULE_ROLE_VIEW_USERS = 'module role view users';

    // module coupon abilities
    case MODULE_ADMIN_ORDER_INDEX = 'module admin order index';
    case MODULE_ADMIN_ORDER_SHOW = 'module admin order show';


    // module categories abilities
    case MODULE_CATEGORY_INDEX = 'module category index';
    case MODULE_CATEGORY_CREATE = 'module category create';
    case MODULE_CATEGORY_UPDATE = 'module category update';
    case MODULE_CATEGORY_DELETE = 'module category delete';

    // module products abilities
    case MODULE_ADMIN_PRODUCT_INDEX = 'module admin product index';
    case MODULE_ADMIN_PRODUCT_UPDATE = 'module admin product update';
    case MODULE_ADMIN_PRODUCT_DELETE = 'module admin product delete';
    case MODULE_ADMIN_PRODUCT_CREATE = 'module admin product create';

    // module brands abilities
    case MODULE_ADMIN_BRAND_INDEX = 'module admin brand index';
    case MODULE_ADMIN_BRAND_UPDATE = 'module admin brand update';
    case MODULE_ADMIN_BRAND_DELETE = 'module admin brand delete';
    case MODULE_ADMIN_BRAND_CREATE = 'module admin brand create';

    // module vendors abilities
    case MODULE_ADMIN_VENDOR_INDEX = 'module admin vendor index';
    case MODULE_ADMIN_VENDOR_UPDATE = 'module admin vendor update';
    case MODULE_ADMIN_VENDOR_DELETE = 'module admin vendor delete';
    case MODULE_ADMIN_VENDOR_CREATE = 'module admin vendor create';

    // module products abilities
    case MODULE_ADMIN_CAMPAIGN_INDEX = 'module admin campaign index';

    // module products abilities
    case MODULE_ADMIN_SETTING_INDEX = 'module admin setting index';

    // module contact us abilities
    case MODULE_ADMIN_CONTACT_INDEX = 'module admin contact index';


    public const PERMISSIONS = [


        //module admins  abilities
        ['key' => self::MODULE_ADMINS_INDEX, 'module' => 'admins'],
        ['key' => self::MODULE_ADMINS_CREATE, 'module' => 'admins'],
        ['key' => self::MODULE_ADMINS_UPDATE, 'module' => 'admins'],
        ['key' => self::MODULE_ADMINS_DELETE, 'module' => 'admins'],


        //module roles abilities
        ['key' => self::MODULE_ROLE_INDEX, 'module' => 'roles'],
        ['key' => self::MODULE_ROLE_CREATE, 'module' => 'roles'],
        ['key' => self::MODULE_ROLE_UPDATE, 'module' => 'roles'],
        ['key' => self::MODULE_ROLE_DELETE, 'module' => 'roles'],
        ['key' => self::MODULE_ROLE_VIEW_PROFILE, 'module' => 'roles'],
        ['key' => self::MODULE_ROLE_VIEW_USERS, 'module' => 'roles'],

        // module order abilities
        ['key' => self::MODULE_ADMIN_ORDER_INDEX, 'module' => 'order'],
        ['key' => self::MODULE_ADMIN_ORDER_SHOW, 'module' => 'order'],

        // module categories abilities
        ['key' => self::MODULE_CATEGORY_INDEX, 'module' => 'category'],
        ['key' => self::MODULE_CATEGORY_CREATE, 'module' => 'category'],
        ['key' => self::MODULE_CATEGORY_UPDATE, 'module' => 'category'],
        ['key' => self::MODULE_CATEGORY_DELETE, 'module' => 'category'],

        // module categories abilities
        ['key' => self::MODULE_CLIENT_INDEX, 'module' => 'client'],

        // module products abilities
        ['key' => self::MODULE_ADMIN_PRODUCT_INDEX, 'module' =>'product'],
        ['key' => self::MODULE_ADMIN_PRODUCT_UPDATE, 'module' =>'product'],
        ['key' => self::MODULE_ADMIN_PRODUCT_DELETE, 'module' =>'product'],
        ['key' => self::MODULE_ADMIN_PRODUCT_CREATE, 'module' =>'product'],


        // module brands abilities
        ['key' => self::MODULE_ADMIN_BRAND_INDEX, 'module' =>'brand'],
        ['key' => self::MODULE_ADMIN_BRAND_UPDATE, 'module' =>'brand'],
        ['key' => self::MODULE_ADMIN_BRAND_DELETE, 'module' =>'brand'],
        ['key' => self::MODULE_ADMIN_BRAND_CREATE, 'module' =>'brand'],


        // module vendors abilities
        ['key' => self::MODULE_ADMIN_VENDOR_INDEX, 'module' =>'vendor'],
        ['key' => self::MODULE_ADMIN_VENDOR_UPDATE, 'module' =>'vendor'],
        ['key' => self::MODULE_ADMIN_VENDOR_DELETE, 'module' =>'vendor'],
        ['key' => self::MODULE_ADMIN_VENDOR_CREATE, 'module' =>'vendor'],

        // module campaigns abilities
        ['key' => self::MODULE_ADMIN_CAMPAIGN_INDEX, 'module' =>'campaign'],

        // module settings abilities
        ['key' => self::MODULE_ADMIN_SETTING_INDEX, 'module' =>'setting'],

        // module contact messages abilities
        ['key' => self::MODULE_ADMIN_CONTACT_INDEX, 'module' =>'contact-messages'],

        ];

    /**
     * @return Collection
     */
    public static function getAllAbilitiesGroupByModule(): Collection
    {
        return collect(self::PERMISSIONS)->map(
            fn($item) => [
                'module' => $item['module'] = $item['alias'] ?? $item['module'] ,
                'key' => $item['key']->value
            ]
        )->groupBy('module');
    }

    /**
     * @return Collection
     */
    public static function getAllAbilitiesByRoleGroupByModule($role): Collection
    {
        $filterPermissions = collect(self::PERMISSIONS)->filter(function ($item) use ($role) {
            if (array_key_exists('role', $item) && $item['role'] === $role) {
                return $item;
            }
        });

        return collect($filterPermissions)->map(
            fn($item) => [
                'module' => $item['module'] = $item['alias'] ?? $item['module']->value,
                'key' => $item['key']->value
            ]
        )->groupBy('module');
    }
}
