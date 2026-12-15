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

{{-- Вкладки концертов --}}
<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <button type="button" id="concertTabActive" class="btn btn-primary" style="width: auto; flex: none;">Актуальные</button>
    <button type="button" id="concertTabArchive" class="btn btn-ghost" style="width: auto; flex: none;">Архивные</button>
</div>

{{-- АКТУАЛЬНЫЕ --}}
<div id="concertPanelActive">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Исполнитель</th>
                    <th>Жанр</th>
                    <th>Пушкинская карта</th>
                    <th>Возраст</th>
                    <th>Дата</th>
                    <th>Площадка</th>
                    <th>Билеты</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($active as $c)
                    <tr>
                        <td>#{{ $c->id }}</td>
                        <td>{{ $c->title }}</td>
                        <td>{{ $c->artist }}</td>
                        <td>{{ $c->genre ?? '—' }}</td>
                        <td>{{ $c->pushkin_card ? 'Да' : 'Нет' }}</td>
                        <td>{{ $c->age_limit ?? '0+' }}</td>
                        <td>{{ $c->concert_date->format('d.m.Y H:i') }}</td>
                        <td>{{ $c->venue }}</td>
                        <td>{{ $c->available_tickets }} / {{ $c->total_tickets }}</td>
                        <td class="actions">
                            <button class="btn btn-ghost js-edit" data-concert="{{ json_encode($c) }}">Изменить</button>
                            <button class="btn btn-danger js-delete-concert" data-id="{{ $c->id }}">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty">Нет актуальных концертов</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- АРХИВНЫЕ --}}
<div id="concertPanelArchive" style="display: none;">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Исполнитель</th>
                    <th>Дата</th>
                    <th>Площадка</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($archive as $c)
                    <tr>
                        <td>#{{ $c->id }}</td>
                        <td>{{ $c->title }}</td>
                        <td>{{ $c->artist }}</td>
                        <td>{{ $c->concert_date->format('d.m.Y H:i') }}</td>
                        <td>{{ $c->venue }}</td>
                        <td class="actions">
                            <button class="btn btn-danger js-delete-concert" data-id="{{ $c->id }}">Удалить</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Нет архивных концертов</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Модалка добавления/редактирования концерта -->
<div class="modal" id="concertModal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-dialog" style="max-width: 560px; width: 95%; max-height: 90vh; overflow-y: auto; overflow-x: hidden; box-sizing: border-box;">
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

            <label>Возрастное ограничение
                <select name="age_limit">
                    <option value="0+">0+</option>
                    <option value="6+">6+</option>
                    <option value="12+">12+</option>
                    <option value="16+">16+</option>
                    <option value="18+">18+</option>
                </select>
            </label>

            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="pushkin_card" value="1">
                Пушкинская карта
            </label>
            
            <label>Дата и время<input name="concert_date" type="datetime-local" required min="{{ date('Y-m-d\TH:i') }}"></label>
            
            <label>Площадка<input name="venue" required></label>
            <label>Описание<textarea name="description" rows="3"></textarea></label>

            <label>Фоновая картинка (URL)
                <input name="image" type="url" placeholder="https://example.com/image.jpg">
            </label>

            {{-- Цены по рядам (8 рядов) --}}
            <div>
                <label style="font-weight: 600; display: block; margin-bottom: 6px;">Цены по рядам (8 рядов):</label>
                <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px;">
                    @for($r = 1; $r <= 8; $r++)
                        <label style="font-size: 12px; min-width: 0;">Ряд {{ $r }}
                            <input name="row_price_{{ $r }}" type="number" min="0" placeholder="3200" style="width: 100%; box-sizing: border-box;">
                        </label>
                    @endfor
                </div>
            </div>
            
            <div class="form-row">
                <label>Всего билетов<input name="total_tickets" type="number" min="1" required></label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Сохранить</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabActive = document.getElementById('concertTabActive');
    const tabArchive = document.getElementById('concertTabArchive');
    const panelActive = document.getElementById('concertPanelActive');
    const panelArchive = document.getElementById('concertPanelArchive');

    tabActive.addEventListener('click', () => {
        panelActive.style.display = '';
        panelArchive.style.display = 'none';
        tabActive.className = 'btn btn-primary';
        tabArchive.className = 'btn btn-ghost';
    });

    tabArchive.addEventListener('click', () => {
        panelActive.style.display = 'none';
        panelArchive.style.display = '';
        tabActive.className = 'btn btn-ghost';
        tabArchive.className = 'btn btn-primary';
    });
});
</script>
@endsection