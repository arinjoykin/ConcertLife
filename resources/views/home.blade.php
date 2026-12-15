@extends('layout')

@section('content')
<section class="hero">
    <h1>Живые концерты — рядом</h1>
    <p>Выберите событие и забронируйте места за пару кликов.</p>
</section>

{{-- Фильтры --}}
<div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; align-items: center;">
    <select id="genreFilter" style="padding: 10px 14px; border-radius: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff; min-width: 180px;">
        <option value="">Все жанры</option>
        <option value="rock">Рок</option>
        <option value="pop">Поп</option>
        <option value="electronic">Электроника</option>
        <option value="jazz">Джаз</option>
        <option value="classic">Классика</option>
        <option value="hip-hop">Хип-хоп</option>
    </select>

    <button id="pushkinFilter" type="button" style="padding: 10px 16px; border-radius: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff; cursor: pointer; transition: background 0.2s;">
        Пушкинская карта
    </button>

    <button id="favFilter" type="button" style="padding: 10px 16px; border-radius: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff; cursor: pointer; transition: background 0.2s;">
        ★ Избранное
    </button>
</div>

<div class="grid concerts-grid">
    @foreach($concerts as $c)
        @php
            $date = $c->concert_date;
            $soldOut = $c->available_tickets <= 0;
            $progress = $c->total_tickets > 0 ? round($c->available_tickets / $c->total_tickets * 100) : 0;

            $priceList = is_array($c->prices) && count($c->prices)
                ? $c->prices
                : [3200, 3500, 3700, 4000, 4300, 4700, 5100, 5500, 5900, 6300];
            $minPrice = min($priceList);
        @endphp
        <article class="card concert-card"
                 data-id="{{ $c->id }}"
                 data-genre="{{ $c->genre }}"
                 data-pushkin="{{ $c->pushkin_card ? '1' : '0' }}"
                 data-prices="{{ json_encode($priceList) }}"
                 style="@if($c->image) background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.85)), url('{{ $c->image }}'); background-size: cover; background-position: center; @endif">
            <div class="card-date">
                <span class="day">{{ $date->format('d') }}</span>
                <span class="month">{{ strtoupper($date->format('M')) }}</span>
                <span class="year" style="font-size: 10px; opacity: 0.7; display: block;">{{ $date->format('Y') }}</span>
            </div>
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px;">
                    <h3 class="card-title" style="margin: 0;">{{ $c->title }}</h3>
                    <div style="display: flex; align-items: center; gap: 6px; flex: none;">
                        <span style="display:inline-block; padding:2px 6px; border-radius:4px; background:#333; color:#fff; font-size:11px; font-weight:700;">
                            {{ $c->age_limit ?? '0+' }}
                        </span>
                        <button type="button" class="fav-btn" data-id="{{ $c->id }}" title="В избранное"
                                style="background:none; border:none; cursor:pointer; font-size:22px; color:#f5a623; line-height:1;">
                            ☆
                        </button>
                    </div>
                </div>

                <p class="card-artist">{{ $c->artist }}</p>

                @if($c->pushkin_card)
                    <p style="margin: 6px 0; font-size: 12px; color: #f5a623; font-weight: 600;">
                        Возможна покупка билета по «Пушкинской карте»
                    </p>
                @endif

                <p class="card-meta">{{ $date->format('H:i') }} · {{ $c->venue }}</p>
                @if($c->description)
                    <p class="card-desc">{{ $c->description }}</p>
                @endif

                <div class="tickets-bar">
                    <div class="tickets-progress"><div style="width: {{ $progress }}%"></div></div>
                    <div class="tickets-info">
                        <span>{{ $c->available_tickets }} / {{ $c->total_tickets }} мест</span>
                        <span class="price">от {{ number_format($minPrice, 0, '.', ' ') }} ₽</span>
                    </div>
                </div>

                @if($soldOut)
                    <button class="btn btn-primary" disabled>Распродано</button>
                @else
                    <button class="btn btn-primary js-book">Забронировать</button>
                @endif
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

            <div class="seats-picker">
                <label style="font-weight: 600;">Выберите места на схеме:</label>
                <div id="modal-seats-grid" style="display: flex; flex-direction: column; gap: 6px; align-items: center; background: #1a1a1a; padding: 12px; border-radius: 8px; max-height: 220px; overflow-y: auto; margin: 8px 0;">
                    <!-- Сетка генерируется скриптом -->
                </div>
                <small id="selected-seat-info" style="color: #aaa;">Места не выбраны</small>
            </div>

            <label>Имя
                <input type="text" name="name" required minlength="2">
            </label>
            
            <label>Email
                <input type="email" name="email" required>
            </label>
            
            <label>Телефон
                <input type="tel" name="phone" required minlength="10" pattern="[0-9\s\-\+\(\)]+" title="Только цифры, пробелы, +, -, ()" placeholder="+7 (999) 123-45-67">
            </label>
            
            <div class="form-total">
                Билетов: <strong id="selectedCount">0</strong><br>
                Итого: <strong id="totalPrice">0 ₽</strong>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Подтвердить бронь</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('bookModal');
    const bookForm = document.getElementById('bookForm');
    const grid = document.getElementById('modal-seats-grid');
    const seatInfo = document.getElementById('selected-seat-info');
    const priceEl = document.getElementById('totalPrice');
    const countEl = document.getElementById('selectedCount');
    const concertIdInput = bookForm.querySelector('input[name="concert_id"]');
    const modalTitle = document.getElementById('modalTitle');

    // --- Избранное ---
    const favBtns = document.querySelectorAll('.fav-btn');
    let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');

    favBtns.forEach(btn => {
        const id = btn.dataset.id;
        if (favorites.includes(id)) {
            btn.textContent = '★';
        }
        btn.addEventListener('click', () => {
            if (favorites.includes(id)) {
                favorites = favorites.filter(f => f !== id);
                btn.textContent = '☆';
            } else {
                favorites.push(id);
                btn.textContent = '★';
            }
            localStorage.setItem('favorites', JSON.stringify(favorites));
        });
    });

    // --- Фильтрация ---
    const genreFilter = document.getElementById('genreFilter');
    const pushkinFilter = document.getElementById('pushkinFilter');
    const favFilter = document.getElementById('favFilter');
    let pushkinActive = false;
    let favActive = false;

    function applyFilters() {
        const genre = genreFilter.value;
        document.querySelectorAll('.concert-card').forEach(card => {
            const cardGenre = card.dataset.genre || '';
            const cardPushkin = card.dataset.pushkin === '1';
            const cardId = card.dataset.id;
            const isFav = favorites.includes(cardId);

            const matchGenre = !genre || cardGenre === genre;
            const matchPushkin = !pushkinActive || cardPushkin;
            const matchFav = !favActive || isFav;

            card.style.display = (matchGenre && matchPushkin && matchFav) ? '' : 'none';
        });
    }

    genreFilter.addEventListener('change', applyFilters);

    pushkinFilter.addEventListener('click', () => {
        pushkinActive = !pushkinActive;
        pushkinFilter.style.background = pushkinActive ? '#f5a623' : '#1a1a1a';
        pushkinFilter.style.color = pushkinActive ? '#000' : '#fff';
        applyFilters();
    });

    favFilter.addEventListener('click', () => {
        favActive = !favActive;
        favFilter.style.background = favActive ? '#f5a623' : '#1a1a1a';
        favFilter.style.color = favActive ? '#000' : '#fff';
        applyFilters();
    });

    // --- Бронирование ---
    const rows = 8;
    const seatsPerRow = 12;
    const defaultPrices = [3200, 3500, 3700, 4000, 4300, 4700, 5100, 5500, 5900, 6300];

    let selectedSeats = [];

    document.querySelectorAll('.js-book').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            const card = e.target.closest('.concert-card');
            const concertId = card.dataset.id;
            const title = card.querySelector('.card-title').textContent;

            const prices = JSON.parse(card.dataset.prices || '[]');
            const effectivePrices = (Array.isArray(prices) && prices.length) ? prices : defaultPrices;

            concertIdInput.value = concertId;
            modalTitle.textContent = 'Бронирование: ' + title;

            bookForm.reset();
            concertIdInput.value = concertId;
            selectedSeats = [];
            seatInfo.textContent = 'Места не выбраны';
            updateSummary();

            try {
                const res = await fetch(`/api/concerts/${concertId}/booked-seats`);
                const booked = await res.json();
                renderGrid(booked, effectivePrices);
            } catch (err) {
                console.error('Ошибка загрузки мест:', err);
                grid.innerHTML = '<p style="color:#f66;">Не удалось загрузить схему</p>';
            }

            modal.hidden = false;
        });
    });

    function renderGrid(booked, prices) {
        grid.innerHTML = '';
        const bookedSet = new Set(booked.map(b => `${b.row}-${b.seat}`));

        for (let row = 1; row <= rows; row++) {
            const rowDiv = document.createElement('div');
            rowDiv.style.display = 'flex';
            rowDiv.style.gap = '6px';
            rowDiv.style.alignItems = 'center';

            const rowLabel = document.createElement('span');
            rowLabel.textContent = row;
            rowLabel.style.width = '18px';
            rowLabel.style.color = '#888';
            rowLabel.style.fontSize = '12px';
            rowDiv.appendChild(rowLabel);

            for (let seat = 1; seat <= seatsPerRow; seat++) {
                const isBooked = bookedSet.has(`${row}-${seat}`);
                const priceIndex = Math.min(prices.length - 1, Math.floor((row - 1) / rows * prices.length));
                const price = prices[priceIndex];
                const color = `hsl(${priceIndex * 36}, 80%, 50%)`;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.row = row;
                btn.dataset.seat = seat;
                btn.dataset.price = price;
                btn.disabled = isBooked;
                btn.title = `Ряд ${row}, место ${seat} — ${isBooked ? 'Занято' : price.toLocaleString('ru-RU') + ' ₽'}`;
                btn.style.cssText = `
                    width: 24px; height: 24px; border-radius: 50%; border: none;
                    background: ${isBooked ? '#555' : color};
                    cursor: ${isBooked ? 'not-allowed' : 'pointer'};
                    transition: transform 0.1s;
                `;

                btn.addEventListener('click', () => {
                    const key = `${row}-${seat}`;
                    const existingIndex = selectedSeats.findIndex(s => s.key === key);

                    if (existingIndex >= 0) {
                        selectedSeats.splice(existingIndex, 1);
                        btn.style.outline = 'none';
                        btn.style.transform = 'scale(1)';
                    } else {
                        selectedSeats.push({ key, row, seat, price });
                        btn.style.outline = '3px solid #fff';
                        btn.style.transform = 'scale(1.2)';
                    }

                    updateSummary();
                });

                rowDiv.appendChild(btn);
            }
            grid.appendChild(rowDiv);
        }
    }

    function updateSummary() {
        const count = selectedSeats.length;
        const total = selectedSeats.reduce((sum, s) => sum + s.price, 0);

        countEl.textContent = count;
        priceEl.textContent = total.toLocaleString('ru-RU') + ' ₽';

        if (count === 0) {
            seatInfo.textContent = 'Места не выбраны';
        } else {
            const list = selectedSeats.map(s => `Ряд ${s.row}, Место ${s.seat}`).join('; ');
            seatInfo.textContent = `Выбрано (${count}): ${list}`;
        }
    }

    bookForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (selectedSeats.length === 0) {
            alert('Пожалуйста, выберите хотя бы одно место на схеме!');
            return;
        }

        const formData = new FormData(bookForm);
        const payload = Object.fromEntries(formData.entries());

        payload.seats = selectedSeats.map(s => ({ row: s.row, seat: s.seat, price: s.price }));
        payload.quantity = selectedSeats.length;

        try {
            const res = await fetch('/api/bookings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();
            if (!res.ok) {
                alert(data.error || 'Ошибка бронирования');
                return;
            }

            alert('Место успешно забронировано!');
            modal.hidden = true;
            location.reload();
        } catch (err) {
            console.error(err);
            alert('Ошибка сети');
        }
    });

    modal.querySelectorAll('[data-close]').forEach(el => {
        el.addEventListener('click', () => modal.hidden = true);
    });
});
</script>
@endsection