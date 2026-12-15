@extends('layout')

@section('content')
<div style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
    <h1 style="font-size: 36px; margin-bottom: 30px;">Ответы на частые вопросы</h1>

    @php
        $faqs = [
            ['q' => 'Как купить билет?', 'a' => '1. Выберите мероприятие на главной.<br>2. Выберите место на схеме зала.<br>3. Нажмите «Оформить заказ» и заполните данные.<br>4. Оплатите заказ в течение 30 минут.'],
            ['q' => 'Что делать, если не пришёл билет?', 'a' => 'Проверьте папку «Спам». Если письма нет — напишите нам через форму ниже.'],
            ['q' => 'Можно ли вернуть билет?', 'a' => 'Возврат возможен не позднее чем за 3 дня до мероприятия.'],
            ['q' => 'Какие способы оплаты доступны?', 'a' => 'Карты МИР, VISA, MasterCard. СБП временно недоступно.'],
            ['q' => 'Нужно ли распечатывать билет?', 'a' => 'Нет, достаточно показать QR-код с экрана телефона.'],
        ];
    @endphp

    <div class="faq-list">
        @foreach($faqs as $i => $faq)
            <div style="border: 1px solid #ddd; border-radius: 12px; margin-bottom: 12px; padding: 16px 20px; background: #fff;">
                <div onclick="toggleFaq({{ $i }})" style="display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-weight: 600; font-size: 18px; color: #111;">
                    <span>{{ $faq['q'] }}</span>
                    <span id="icon-{{ $i }}" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; background: #f5a623; color: #000; border-radius: 50%; font-size: 18px;">+</span>
                </div>
                <div id="answer-{{ $i }}" style="display: none; margin-top: 12px; line-height: 1.6; color: #333;">
                    {!! $faq['a'] !!}
                </div>
            </div>
        @endforeach
    </div>

    <h2 style="margin-top: 40px;">Задать вопрос</h2>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <form method="POST" action="{{ route('help.send') }}" style="display: flex; flex-direction: column; gap: 10px; max-width: 500px;">
        @csrf
        <input type="text" name="name" placeholder="Ваше имя" required style="padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
        <input type="email" name="email" placeholder="Email" required style="padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
        <textarea name="message" placeholder="Ваш вопрос" required rows="4" style="padding: 10px; border: 1px solid #ccc; border-radius: 8px;"></textarea>
        <button type="submit" style="padding: 10px 20px; background: #111; color: #fff; border: none; border-radius: 8px; cursor: pointer;">Отправить</button>
    </form>
</div>

<script>
function toggleFaq(i) {
    const ans = document.getElementById('answer-' + i);
    const icon = document.getElementById('icon-' + i);
    const isOpen = ans.style.display !== 'none';
    ans.style.display = isOpen ? 'none' : 'block';
    icon.textContent = isOpen ? '+' : '×';
}
</script>
@endsection