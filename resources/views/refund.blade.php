@extends('layout')

@section('content')
<div style="max-width: 480px; margin: 60px auto; padding: 24px; background:#1a1a1a; border-radius:16px;">
    <h1 style="font-size:28px; margin-bottom:16px;">Возврат билетов</h1>
    <p style="color:#aaa; margin-bottom:24px;">
        Укажите номер заказа, телефон или адрес электронной почты, который вы использовали при покупке билета
    </p>

    @if(session('success'))
        <div style="background: #143d24; border: 1px solid #1f7a4d; color: #4ade80; padding: 14px 16px; border-radius: 10px; margin-bottom: 16px;">
            <p style="margin: 0 0 6px; font-weight: 600;">{{ session('success') }}</p>
            <p style="margin: 0; font-size: 14px; color: #a7f3d0;">Деньги вернутся на счёт в течение 24 часов.</p>
            <p style="margin: 8px 0 0; font-size: 13px; color: #aaa;">
                Возврат на главную через <strong id="countdown">5</strong> сек.
            </p>
            <a href="{{ route('home') }}" class="btn btn-primary"
               style="display: inline-block; margin-top: 10px; width: auto; flex: none;">
                На главную
            </a>
        </div>

        <script>
            let sec = 5;
            const el = document.getElementById('countdown');
            const timer = setInterval(() => {
                sec--;
                if (el) el.textContent = sec;
                if (sec <= 0) {
                    clearInterval(timer);
                    window.location.href = "{{ route('home') }}";
                }
            }, 1000);
        </script>
    @endif

    @if($errors->any())
        <p style="color:#f87171; margin-bottom:12px;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('refund.submit') }}" style="display:flex; flex-direction:column; gap:12px;">
        @csrf
        <input type="text" name="order_id" placeholder="Номер заказа" value="{{ old('order_id') }}" required
               style="padding:14px; border-radius:12px; border:1px solid #333; background:#111; color:#fff;">
        <input type="text" name="contact" placeholder="Номер телефона или электронная почта" value="{{ old('contact') }}" required
               style="padding:14px; border-radius:12px; border:1px solid #333; background:#111; color:#fff;">
        <small style="color:#888;">Телефон в формате +7 (999) 999-XX-XX</small>

        <button type="submit" class="btn btn-primary btn-block">Перейти к возврату</button>
        <small style="color:#888; text-align:center;">Нажимая кнопку, вы соглашаетесь с условиями возврата</small>
    </form>
</div>
@endsection