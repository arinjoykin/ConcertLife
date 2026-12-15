@extends('layout')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="page-title" style="margin: 0;">Бронирования</h1>
</div>

{{-- Вкладки --}}
<div style="display: flex; gap: 10px; margin-bottom: 24px;">
    <button type="button" id="tabUpcoming"
            class="btn btn-primary"
            style="width: auto; flex: none;">
        Предстоящие
    </button>
    <button type="button" id="tabArchive"
            class="btn btn-ghost"
            style="width: auto; flex: none;">
        Архивные
    </button>
</div>

{{-- Вкладка: ПРЕДСТОЯЩИЕ --}}
<div id="panelUpcoming">
    <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
        <a href="{{ route('refund') }}" class="btn btn-ghost" style="width: auto; flex: none;">Возврат билетов</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Концерт</th>
                    <th>Клиент</th>
                    <th>Email</th>
                    <th>Места</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата концерта</th>
                    <th>Дата брони</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcoming as $b)
                    <tr>
                        <td>#{{ $b->id }}</td>
                        <td>{{ $b->concert->title }}<br><small>{{ $b->concert->artist }}</small></td>
                        <td>{{ $b->customer_name }}<br><small>{{ $b->customer_phone }}</small></td>
                        <td>{{ $b->customer_email }}</td>
                        <td>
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
                        <td><small>{{ $b->concert->concert_date->format('d.m.Y H:i') }}</small></td>
                        <td><small>{{ $b->created_at->format('d.m.Y H:i') }}</small></td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty">Нет предстоящих бронирований</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Вкладка: АРХИВНЫЕ --}}
<div id="panelArchive" style="display: none;">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Концерт</th>
                    <th>Клиент</th>
                    <th>Email</th>
                    <th>Места</th>
                    <th>Кол-во</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата концерта</th>
                    <th>Дата брони</th>
                </tr>
            </thead>
            <tbody>
                @forelse($archive as $b)
                    <tr>
                        <td>#{{ $b->id }}</td>
                        <td>{{ $b->concert->title }}<br><small>{{ $b->concert->artist }}</small></td>
                        <td>{{ $b->customer_name }}<br><small>{{ $b->customer_phone }}</small></td>
                        <td>{{ $b->customer_email }}</td>
                        <td>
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
                        <td><small>{{ $b->concert->concert_date->format('d.m.Y H:i') }}</small></td>
                        <td><small>{{ $b->created_at->format('d.m.Y H:i') }}</small></td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty">Нет архивных бронирований</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabUpcoming = document.getElementById('tabUpcoming');
    const tabArchive = document.getElementById('tabArchive');
    const panelUpcoming = document.getElementById('panelUpcoming');
    const panelArchive = document.getElementById('panelArchive');

    function activateTab(tab) {
        if (tab === 'upcoming') {
            panelUpcoming.style.display = '';
            panelArchive.style.display = 'none';
            tabUpcoming.className = 'btn btn-primary';
            tabArchive.className = 'btn btn-ghost';
        } else {
            panelUpcoming.style.display = 'none';
            panelArchive.style.display = '';
            tabUpcoming.className = 'btn btn-ghost';
            tabArchive.className = 'btn btn-primary';
        }
    }

    tabUpcoming.addEventListener('click', () => activateTab('upcoming'));
    tabArchive.addEventListener('click', () => activateTab('archive'));
});
</script>
@endsection