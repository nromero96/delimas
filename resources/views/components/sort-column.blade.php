@props(['column', 'scope' => 'sort', 'default' => null])

@php
    $directionKey = $scope . '_dir';
    $selected = request()->query($scope);
    $active = $selected === $column || ($selected === null && $default !== null);
    $direction = $selected === null ? $default : (request()->query($directionKey) === 'desc' ? 'desc' : 'asc');
    $nextDirection = $active && $direction === 'asc' ? 'desc' : 'asc';
    $query = request()->query();
    unset($query['page']);
    $query[$scope] = $column;
    $query[$directionKey] = $nextDirection;
    $url = request()->url() . '?' . http_build_query($query);
@endphp

<th scope="col" @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif {{ $attributes }}>
    <a href="{{ $url }}" class="text-reset text-decoration-none">
        {{ $slot }}
        <i class="bi {{ $active ? ($direction === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : 'bi-arrow-down-up' }}" aria-hidden="true"></i>
        <span class="visually-hidden">Ordenar {{ $nextDirection === 'asc' ? 'ascendente' : 'descendente' }}</span>
    </a>
</th>
