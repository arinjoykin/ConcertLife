@extends('layout')

@section('content')
<section class="hero">
    <h1>Живые концерты — рядом</h1>
    <p>Выберите событие и забронируйте места за пару кликов.</p>
</section>

<div class="grid concerts-grid">
    @foreach($concerts as $c)
        @php
            $date = $c->concert_date;
            $soldOut = $c->available_tickets <= 0;
            $progress = $c->total_tickets > 0 ? round($c->available_tickets / $c->total_tickets * 100) : 0;
        @endphp
        <article class="card concert-card" data-id="{{ $c->id }}">
            <div class="card-date">
                <span class="day">{{ $date->format('d') }}</span>
                <span class="month">{{ strtoupper($date->format('M')) }}</span>
            </div>
            <div class="card-body">
                <h3 class="card-title">{{ $c->title }}</h3>
                <p class="card-artist">{{ $c->artist }}</p>
                <p class="card-meta">{{ $date->format('H:i') }} · {{ $c->venue }}</p>
                @if($c->description)
                    <p class="card-desc">{{ $c->description }}</p>
                @endif

                <div class="tickets-bar">
                    <div class="tickets-progress"><div style="width: {{ $progress }}%"></div></div>
                    <div class="tickets-info">
                        <span>{{ $c->available_tickets }} / {{ $c->total_tickets }} мест</span>
                        <span class="price">{{ number_format($c->price, 0, '.', ' ') }} ₽</span>
                    </div>
                </div>

                <button class="btn btn-primary js-book" {{ $soldOut ? 'disabled' : '' }}>
                    {{ $soldOut ? 'Распродано' : 'Забронировать' }}
                </button>
            </div>
        </article>
    @endforeach
</div>

<!-- Модалка бронирования -->
<div class="modal" id="bookModal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-dialog">
        <button class="modal-close" data-close aria-label="Закрыть">×</button>
        <h2 id="modalTitle">Бронирование</h2>
        <form id="bookForm" class="form">
            <input type="hidden" name="concert_id">
            
            <label>Имя
                <input type="text" name="name" required minlength="2">
            </label>
            
            <label>Email
                <input type="email" name="email" required>
            </label>
            
            <label>Телефон
                <input type="tel" name="phone" required minlength="10" pattern="[0-9\s\-\+\(\)]+" title="Только цифры, пробелы, +, -, ()" placeholder="+7 (999) 123-45-67">
            </label>
            
            <label>Количество билетов
                <input type="number" name="quantity" min="1" value="1" required>
            </label>
            
            <div class="form-total">Итого: <strong id="totalPrice">0 ₽</strong></div>
            <button type="submit" class="btn btn-primary btn-block">Подтвердить бронь</button>
        </form>
    </div>
</div>
@endsection