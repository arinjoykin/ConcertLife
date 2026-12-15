@extends('layout')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 0 20px; color: #fff;">
    <h1 style="font-size: 28px;">{{ $concert->title ?? 'Выбор места' }}</h1>
    <p style="color: #aaa;">Выберите место на схеме зала</p>

    @if($errors->any())
        <p style="color: #ff6b6b;">{{ $errors->first() }}</p>
    @endif

    {{-- Легенда цен --}}
    <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; font-size: 14px;">
        @foreach($prices as $i => $price)
            <span style="display: inline-flex; align-items: center; gap: 6px;">
                <span style="width: 14px; height: 14px; border-radius: 50%; display: inline-block; background: hsl({{ $i * 36 }}, 80%, 50%);"></span>
                {{ number_format($price, 0, '', ' ') }} ₽
            </span>
        @endforeach
    </div>

    {{-- Сетка мест --}}
    <form method="POST" action="{{ route('seats.book', $concert->id) }}" id="seat-form">
        @csrf
        <input type="hidden" name="row" id="selected-row">
        <input type="hidden" name="seat" id="selected-seat">

        <div id="seats-grid" style="display: flex; flex-direction: column; gap: 10px; align-items: center; padding: 20px; background: #1a1a1a; border-radius: 12px;">
            @for($row = 1; $row <= $rows; $row++)
                <div style="display: flex; gap: 8px; align-items: center;">
                    <span style="width: 24px; color: #888; font-size: 12px;">{{ $row }}</span>
                    @for($seat = 1; $seat <= $seatsPerRow; $seat++)
                        @php
                            $isBooked = in_array($row . '-' . $seat, $bookedSeats);
                            $priceIndex = min(count($prices) - 1, intval(($row - 1) / $rows * count($prices)));
                            $price = $prices[$priceIndex];
                            $color = "hsl(" . ($priceIndex * 36) . ", 80%, 50%)";
                        @endphp
                        <button
                            type="button"
                            class="seat-btn {{ $isBooked ? 'booked' : '' }}"
                            data-price="{{ $price }}"
                            data-row="{{ $row }}"
                            data-seat="{{ $seat }}"
                            @if($isBooked) disabled @endif
                            onclick="selectSeat(this)"
                            style="width: 26px; height: 26px; border-radius: 50%; border: none; background: {{ $isBooked ? '#555' : $color }}; cursor: {{ $isBooked ? 'not-allowed' : 'pointer' }};"
                            title="Ряд {{ $row }}, место {{ $seat }} — {{ $isBooked ? 'Занято' : number_format($price, 0, '', ' ') . ' ₽' }}">
                        </button>
                    @endfor
                </div>
            @endfor
        </div>

        <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; background: #1a1a1a; border-radius: 12px;">
            <div>
                <strong>Выбрано:</strong> <span id="selected-info">место не выбрано</span><br>
                <strong>Сумма:</strong> <span id="total-price">0</span> ₽
            </div>
            <button type="submit" id="checkout-btn" disabled style="padding: 12px 24px; background: #f5a623; color: #000; border: none; border-radius: 8px; cursor: not-allowed; font-weight: 600;">
                Забронировать
            </button>
        </div>
    </form>
</div>

<script>
let selectedBtn = null;

function selectSeat(btn) {
    if (selectedBtn) {
        selectedBtn.style.outline = 'none';
        selectedBtn.style.transform = 'scale(1)';
    }
    if (selectedBtn === btn) {
        selectedBtn = null;
        document.getElementById('selected-row').value = '';
        document.getElementById('selected-seat').value = '';
        document.getElementById('selected-info').textContent = 'место не выбрано';
        document.getElementById('total-price').textContent = '0';
        document.getElementById('checkout-btn').disabled = true;
        document.getElementById('checkout-btn').style.cursor = 'not-allowed';
        return;
    }

    selectedBtn = btn;
    btn.style.outline = '3px solid #fff';
    btn.style.transform = 'scale(1.2)';

    document.getElementById('selected-row').value = btn.dataset.row;
    document.getElementById('selected-seat').value = btn.dataset.seat;
    document.getElementById('selected-info').textContent = `Ряд ${btn.dataset.row}, место ${btn.dataset.seat}`;
    document.getElementById('total-price').textContent = Number(btn.dataset.price).toLocaleString('ru-RU');
    document.getElementById('checkout-btn').disabled = false;
    document.getElementById('checkout-btn').style.cursor = 'pointer';
}
</script>
@endsection