<?php

namespace App\Classes;

use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class Helpmate
{
    /*if col not exist , no error*/
    public static function unset_array(&$array, $unset_array)
    {
        foreach ($unset_array as $item) {
            unset($array[$item]);
        }
        return $array;
    }


    /*trans column in excel filters end point*/
    public static function trans_column($columns)
    {
        foreach ($columns as &$item)
            $item = __('column.' . $item);
        return $columns;
    }

    /*try view array like pagination*/
    public static function paginate($items, $perPage = 2, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);

        $items = $items instanceof Collection ? $items : Collection::make($items);

        $options['path'] = $options['path'] ?? url()->current();
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    /*convert size to readable format*/
    public static function convert_size_to_read_format($s)
    {
        $size = ['KB', 'MB', 'GB', 'TB'];
        $current_s_type = 0;
        for ($i = 0, $iMax = count($size); $i < $iMax; $i++) {
            if ($s > 1024) {
                $current_s_type = $i;
                $s /= 1024;
            }
        }
        return $s ? round($s, 2) . ' ' . $size[$current_s_type] : null;
    }


    public static function generate_random_password()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

        // generate a pin based on 2 * 7 digits + a random character
        $pin = mt_rand(1000, 9999)
            . mt_rand(1000, 9999)
            . $characters[rand(0, strlen($characters) - 1)];

        // shuffle the result
        return str_shuffle($pin);
    }

    /**
     * @param Abilities|string $ability
     * @return bool
     */
    public static function checkAbility(Abilities|string $ability): bool
    {
        if (!Auth::guard('admin')->user()) {
            return false;
        }


          return Auth::guard('admin')->user()->can($ability->value ?? $ability)  ;
    }

    public static function updateElfilterRequest($elfilter)
    {
        if (data_get($elfilter, 'created_at')) {
            $created_at = [];
            if ($elfilter['created_at'][0] ?? false) {
                $created_at[0] = date('m/d/Y', strtotime($elfilter['created_at'][0]));
                if ($elfilter['created_at'][1] ?? false)
                    $created_at[1] = date('m/d/Y', strtotime($elfilter['created_at'][1]));
                $elfilter['created_at'] = [$created_at[0], $created_at[1] ?? null];
            }
        }
        if (data_get($elfilter, 'received_at')) {
            $created_at = [];
            if ($elfilter['received_at'][0] ?? false) {
                $created_at[0] = date('m/d/Y', strtotime($elfilter['received_at'][0]));
                if ($elfilter['received_at'][1] ?? false)
                    $created_at[1] = date('m/d/Y', strtotime($elfilter['received_at'][1]));
                $elfilter['received_at'] = [$created_at[0], $created_at[1] ?? null];
            }
        }
        return $elfilter;
    }

    public static function toFixed($number, $decimals = 2)
    {
        return round($number * 1);
        return number_format($number, $decimals, '.', '') * 1;
    }

    public static function tryDivision($number=null,$division=null): float|int|null
    {
        if ($division && $number){
            return $number/$division;
        }
        return null;
    }

    public static function to_string_price($number)
    {
        return number_format($number, '2', '.', ',');
    }


    public static function tryDelete($row): bool
    {
        try {
            $row->delete();
        } catch (\Throwable  $e) {
            return false;
        }
        return true;
    }

    public static function tryForceDelete($row): bool
    {
        try {
            $row->forceDelete();
        } catch (\Throwable  $e) {
            return false;
        }
        return true;
    }

    public static function dropColumnIfExist($table, ...$columns): void
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                Schema::table($table, function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }

    public static function dropConstrainedForeignIdIfExist($table, ...$columns): void
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                Schema::table($table, function (Blueprint $table) use ($column) {
                    $table->dropConstrainedForeignId($column);
                });
            }
        }
    }

    public static function unsetGet(&$item, $key)
    {
        $value = data_get($item, $key);
        unset($item[$key]);
        return $value;
    }

    public static function getTotalCompletedPercentForItems3(array $completed_with_key_percent = []): float|int
    {
        $percent = array_keys($completed_with_key_percent);
        $completed = array_values($completed_with_key_percent);
        $totalSections = count($percent);
        $totalCompletedPercentage = 0;
        for ($i = 0; $i < $totalSections; $i++) {
            $sectionPercentage = $completed[$i] * ($percent[$i] / 100);
            $totalCompletedPercentage += $sectionPercentage;
        }
        return number_format($totalCompletedPercentage, 2, '.', '') * 1;
    }

    public static function getTotalCompletedPercentForItems(array $completed = [], array $percent = []): float|int
    {
        $totalSections = count($percent);
        $totalCompletedPercentage = 0;
        for ($i = 0; $i < $totalSections; $i++) {
            $sectionPercentage = $completed[$i] * ($percent[$i] / 100);
            $totalCompletedPercentage += $sectionPercentage;
        }
        return number_format($totalCompletedPercentage, 2, '.', '') * 1;
    }


}
