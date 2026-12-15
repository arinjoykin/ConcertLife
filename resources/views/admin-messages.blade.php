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

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
    <h2 style="margin: 0;">Вопросы пользователей</h2>

    <select id="statusFilter" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff;">
        <option value="">Все статусы</option>
        <option value="pending">Ждёт ответа</option>
        <option value="answered">Ответ дан</option>
    </select>
</div>

@if($messages->isEmpty())
    <p style="color: #aaa;">Пока нет сообщений.</p>
@else
    <div style="display: flex; gap: 20px; align-items: flex-start; width: 100%; max-width: 100%; overflow: hidden;">
        {{-- Список вопросов слева --}}
        <div id="messagesList" style="flex: 0 0 300px; max-width: 300px; max-height: 500px; overflow-y: auto; border: 1px solid #333; border-radius: 8px;">
            @foreach($messages as $msg)
                <div class="msg-item" data-id="{{ $msg->id }}" data-status="{{ $msg->status }}"
                     style="padding: 12px; border-bottom: 1px solid #333; cursor: pointer; transition: background 0.2s;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                        <strong style="color: #fff;">{{ $msg->name }}</strong>
                        <span class="status-badge" style="font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 700;
                            background: {{ $msg->status === 'answered' ? '#1f7a4d' : '#7a5a1f' }};
                            color: #fff;">
                            {{ $msg->status === 'answered' ? 'Отвечен' : 'Ждёт' }}
                        </span>
                    </div>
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
document.addEventListener('DOMContentLoaded', () => {
    const messages = @json($messages);
    const messageView = document.getElementById('message-view');
    const statusFilter = document.getElementById('statusFilter');
    const items = document.querySelectorAll('.msg-item');

    // Фильтр по статусу
    statusFilter.addEventListener('change', () => {
        const val = statusFilter.value;
        items.forEach(item => {
            const st = item.dataset.status;
            item.style.display = (!val || st === val) ? '' : 'none';
        });
    });

    items.forEach(el => {
        el.addEventListener('click', () => {
            items.forEach(i => i.style.background = 'transparent');
            el.style.background = '#222';

            const id = parseInt(el.dataset.id);
            const msg = messages.find(m => m.id === id);
            if (!msg) return;

            const safeMessage = msg.message.replace(/</g, '&lt;').replace(/>/g, '&gt;');
            const safeReply = (msg.reply || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');

            messageView.innerHTML = `
                <div style="margin-bottom: 16px;">
                    <h3 style="margin: 0; color: #fff;">${msg.name}</h3>
                    <p style="margin: 4px 0; color: #aaa;">${msg.email} · ${new Date(msg.created_at).toLocaleString('ru-RU')}</p>
                    <span style="display:inline-block; margin-top:4px; padding:2px 8px; border-radius:4px; font-size:12px; font-weight:700;
                        background: ${msg.status === 'answered' ? '#1f7a4d' : '#7a5a1f'}; color:#fff;">
                        ${msg.status === 'answered' ? 'Ответ дан' : 'Ждёт ответа'}
                    </span>
                </div>
                <div style="background: #111; padding: 16px; border-radius: 8px; margin-bottom: 20px; white-space: pre-wrap; color: #eee; overflow-wrap: break-word; word-break: break-word;">
                    ${safeMessage}
                </div>
                ${msg.reply ? `
                    <div style="margin-bottom: 20px;">
                        <strong style="color:#4ade80;">Ваш ответ:</strong>
                        <div style="background: #111; padding: 16px; border-radius: 8px; margin-top: 8px; white-space: pre-wrap; color: #eee;">
                            ${safeReply}
                        </div>
                    </div>
                ` : ''}
                <form id="replyForm" style="display: flex; flex-direction: column; gap: 10px; width: 100%;">
                    <textarea id="replyText" placeholder="Напишите ответ..." rows="4" style="padding: 10px; border-radius: 8px; border: 1px solid #333; background: #111; color: #fff; width: 100%; box-sizing: border-box;"></textarea>
                    <button type="submit" class="btn btn-primary" style="align-self: flex-start; width: auto; flex: none;">
                        ${msg.status === 'answered' ? 'Обновить ответ' : 'Отправить ответ'}
                    </button>
                </form>
            `;

            document.getElementById('replyForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                const reply = document.getElementById('replyText').value.trim();
                if (!reply) return alert('Введите текст ответа');

                try {
                    const res = await fetch(`/admin/messages/${msg.id}/reply`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ reply }),
                    });

                    if (!res.ok) throw new Error('Ошибка отправки');

                    alert('Ответ сохранён!');
                    location.reload();
                } catch (err) {
                    console.error(err);
                    alert('Не удалось сохранить ответ');
                }
            });
        });
    });
});
</script>
@endsection