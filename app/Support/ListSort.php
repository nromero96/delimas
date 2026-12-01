<?php

namespace App\Support;

class ListSort
{
    public static function apply($query, array $columns, string $scope = 'sort')
    {
        $key = request()->query($scope);
        $direction = request()->query($scope . '_dir') === 'desc' ? 'desc' : 'asc';

        if (is_string($key) && isset($columns[$key])) {
            $query->reorder();
            foreach ((array) $columns[$key] as $column) {
                $query->orderBy($column, $direction);
            }
        }

        return $query;
    }
}
