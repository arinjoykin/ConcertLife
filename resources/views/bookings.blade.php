@extends('layout')

@section('content')
<h1 class="page-title">Бронирования</h1>
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Концерт</th>
                <th>Клиент</th>
                <th>Email</th>
                <th>Места</th> {{-- НОВАЯ КОЛОНКА --}}
                <th>Кол-во</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td>#{{ $b->id }}</td>
                    <td>{{ $b->concert->title }}<br><small>{{ $b->concert->artist }}</small></td>
                    <td>{{ $b->customer_name }}<br><small>{{ $b->customer_phone }}</small></td>
                    <td>{{ $b->customer_email }}</td>
                    <td>
                        {{-- Вывод ряда и места --}}
                        @if($b->row && $b->seat)
                            Ряд {{ $b->row }}, Место {{ $b->seat }}
                        @else
                            <small style="color: #888;">—</small>
                        @endif
                    </td>
                    <td>{{ $b->quantity }}</td>
                    <td>{{ number_format($b->total_price, 0, '.', ' ') }} ₽</td>
                    <td>
                        <span class="badge badge-{{ $b->status }}">
                            {{ $b->status === 'confirmed' ? 'Подтверждено' : 'Отменено' }}
                        </span>
                    </td>
                    <td><small>{{ $b->created_at->format('d.m.Y H:i') }}</small></td>
                    <td class="actions">
                        @if($b->status === 'confirmed')
                            <button class="btn btn-ghost js-cancel" data-id="{{ $b->id }}">Отменить</button>
                        @endif
                        <button class="btn btn-danger js-delete-booking" data-id="{{ $b->id }}">Удалить</button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="empty">Нет бронирований</td></tr> {{-- colspan изменили с 9 на 10 --}}
            @endforelse
        </tbody>
    </table>
</div>
@endsection