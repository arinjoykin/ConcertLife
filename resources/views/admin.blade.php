@extends('layout')

@section('content')
<h1 class="page-title">Админка</h1>

<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <a href="{{ route('admin') }}"
       class="btn {{ request()->routeIs('admin') ? 'btn-primary' : 'btn-ghost' }}"
       style="width: auto; flex: none;">
        Концерты
    </a>
    <a href="{{ route('admin.messages') }}"
       class="btn {{ request()->routeIs('admin.messages') ? 'btn-primary' : 'btn-ghost' }}"
       style="width: auto; flex: none;">
        Вопросы
    </a>
</div>

<div class="page-head">
    <h2 style="font-size: 24px;">Управление концертами</h2>
    <button class="btn btn-primary js-new-concert">+ Добавить концерт</button>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Исполнитель</th>
                <th>Жанр</th>
                <th>Пушкинская карта</th>
                <th>Дата</th>
                <th>Площадка</th>
                <th>Билеты</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($concerts as $c)
                <tr>
                    <td>#{{ $c->id }}</td>
                    <td>{{ $c->title }}</td>
                    <td>{{ $c->artist }}</td>
                    <td>{{ $c->genre ?? '—' }}</td>
                    <td>{{ $c->pushkin_card ? 'Да' : 'Нет' }}</td>
                    <td>{{ $c->concert_date->format('d.m.Y H:i') }}</td>
                    <td>{{ $c->venue }}</td>
                    <td>{{ $c->available_tickets }} / {{ $c->total_tickets }}</td>
                    <td class="actions">
                        <button class="btn btn-ghost js-edit" data-concert="{{ json_encode($c) }}">Изменить</button>
                        <button class="btn btn-danger js-delete-concert" data-id="{{ $c->id }}">Удалить</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Модалка добавления/редактирования концерта -->
<div class="modal" id="concertModal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-dialog">
        <button class="modal-close" data-close>×</button>
        <h2 id="concertModalTitle">Новый концерт</h2>
        <form id="concertForm" class="form">
            <input type="hidden" name="id">
            
            <label>Название<input name="title" required></label>
            <label>Исполнитель<input name="artist" required></label>
            
            <label>Жанр
                <select name="genre">
                    <option value="">Не указан</option>
                    <option value="rock">Рок</option>
                    <option value="pop">Поп</option>
                    <option value="electronic">Электроника</option>
                    <option value="jazz">Джаз</option>
                    <option value="classic">Классика</option>
                    <option value="hip-hop">Хип-хоп</option>
                </select>
            </label>

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="pushkin_card" value="1">
                Пушкинская карта
            </label>
            
            <!-- Ограничение на выбор даты в прошлом -->
            <label>Дата и время<input name="concert_date" type="datetime-local" required min="{{ date('Y-m-d\TH:i') }}"></label>
            
            <label>Площадка<input name="venue" required></label>
            <label>Описание<textarea name="description" rows="3"></textarea></label>
            
            <div class="form-row">
                <label>Всего билетов<input name="total_tickets" type="number" min="1" required></label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Сохранить</button>
        </form>
    </div>
</div>
@endsection