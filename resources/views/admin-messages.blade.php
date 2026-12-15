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

<h2 style="margin-bottom: 16px;">Вопросы пользователей</h2>

@if($messages->isEmpty())
    <p style="color: #aaa;">Пока нет сообщений.</p>
@else
    <div style="display: flex; gap: 20px; align-items: flex-start; width: 100%; max-width: 100%; overflow: hidden;">
        {{-- Список вопросов слева --}}
        <div style="flex: 0 0 300px; max-width: 300px; max-height: 500px; overflow-y: auto; border: 1px solid #333; border-radius: 8px;">
            @foreach($messages as $msg)
                <div class="msg-item" data-id="{{ $msg->id }}" style="padding: 12px; border-bottom: 1px solid #333; cursor: pointer; transition: background 0.2s;">
                    <strong style="color: #fff;">{{ $msg->name }}</strong>
                    <div style="font-size: 12px; color: #aaa;">{{ $msg->created_at->format('d.m.Y H:i') }}</div>
                    <div style="font-size: 13px; color: #ccc; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ \Illuminate\Support\Str::limit($msg->message, 40) }}
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Просмотр и ответ справа --}}
        <div id="message-view" style="flex: 1; min-width: 0; background: #1a1a1a; border-radius: 12px; padding: 24px; min-height: 400px; overflow-wrap: break-word; word-break: break-word;">
            <p style="color: #aaa;">Выберите вопрос слева, чтобы прочитать его полностью.</p>
        </div>
    </div>
@endif

<script>
    const messages = @json($messages);

    document.querySelectorAll('.msg-item').forEach(el => {
        el.addEventListener('click', () => {
            document.querySelectorAll('.msg-item').forEach(i => i.style.background = 'transparent');
            el.style.background = '#222';

            const id = parseInt(el.dataset.id);
            const msg = messages.find(m => m.id === id);
            if (!msg) return;

            const safeMessage = msg.message.replace(/</g, '&lt;').replace(/>/g, '&gt;');

            document.getElementById('message-view').innerHTML = `
                <div style="margin-bottom: 16px;">
                    <h3 style="margin: 0; color: #fff;">${msg.name}</h3>
                    <p style="margin: 4px 0; color: #aaa;">${msg.email} · ${new Date(msg.created_at).toLocaleString('ru-RU')}</p>
                </div>
                <div style="background: #111; padding: 16px; border-radius: 8px; margin-bottom: 20px; white-space: pre-wrap; color: #eee; overflow-wrap: break-word; word-break: break-word;">
                    ${safeMessage}
                </div>
                <form id="replyForm" style="display: flex; flex-direction: column; gap: 10px; width: 100%;">
                    <textarea id="replyText" placeholder="Напишите ответ..." rows="4" style="padding: 10px; border-radius: 8px; border: 1px solid #333; background: #111; color: #fff; width: 100%; box-sizing: border-box;"></textarea>
                    <button type="submit" class="btn btn-primary" style="align-self: flex-start; width: auto; flex: none;">Отправить ответ</button>
                </form>
            `;

            document.getElementById('replyForm').addEventListener('submit', (e) => {
                e.preventDefault();
                const reply = document.getElementById('replyText').value.trim();
                if (!reply) return alert('Введите текст ответа');
                alert(`Ответ для ${msg.email} (демо):\n\n${reply}`);
            });
        });
    });
</script>
@endsection