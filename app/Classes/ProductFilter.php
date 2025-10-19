<?php

namespace App\Classes;

use Illuminate\Support\Collection;

trait ProductFilter
{

    public function filters(): array
    {
        return [];
    }

    /**
     * @return $this
     */
    public function filter(): static
    {
        foreach ($this->filters() as $filter) {
            if (request($filter->key) !== null) {
                data_get($filter, 'callback')(request($filter->key));
            }
        }
        return $this;
    }

    /**
     * @return Collection
     */
    public function getFilters($use_chart_view_type = false, $period_chart_column = 'created_at'): Collection
    {
        $filters = [];
        foreach ($this->filters() as $filter) {
            unset($filter->callback);
            $filters[$filter->key] = $filter->toArray();
        }
        if ($use_chart_view_type && request()->get($period_chart_column)) {
            $filters['chart_view_type'] = (new (ChartViewTypeFilter::class))->toArray();
        }
        return collect($filters);
    }


}
