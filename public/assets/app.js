const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const api = {
    async req(url, opts = {}) {
        const res = await fetch(url, {
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            ...opts,
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || data.error || 'Ошибка запроса');
        return data;
    },
    get(url) { return this.req(url); },
    post(url, body) { return this.req(url, { method: 'POST', body: JSON.stringify(body) }); },
    put(url, body) { return this.req(url, { method: 'PUT', body: JSON.stringify(body) }); },
    del(url) { return this.req(url, { method: 'DELETE' }); },
};

function toast(msg, isError = false) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.toggle('error', isError);
    el.classList.add('show');
    clearTimeout(el._t);
    el._t = setTimeout(() => el.classList.remove('show'), 2600);
}

function openModal(id) { document.getElementById(id).hidden = false; document.body.style.overflow = 'hidden'; }
function closeModal(id) { document.getElementById(id).hidden = true; document.body.style.overflow = ''; }

document.querySelectorAll('[data-close]').forEach(el => {
    el.addEventListener('click', (e) => {
        const modal = e.target.closest('.modal');
        if (modal) closeModal(modal.id);
    });
});

// --- Отмена и удаление броней (в разделе "Бронирования") ---
document.addEventListener('click', async (e) => {
    if (e.target.classList.contains('js-cancel')) {
        if (!confirm('Отменить бронирование?')) return;
        try { await api.post(`/api/bookings/${e.target.dataset.id}/cancel`, {}); toast('Бронь отменена'); setTimeout(() => window.location.reload(), 800); } catch (err) { toast(err.message, true); }
    }
    if (e.target.classList.contains('js-delete-booking')) {
        if (!confirm('Удалить бронь навсегда?')) return;
        try { await api.del(`/api/bookings/${e.target.dataset.id}`); toast('Бронь удалена'); setTimeout(() => window.location.reload(), 800); } catch (err) { toast(err.message, true); }
    }
});

// --- Админка: концерты ---
const concertForm = document.getElementById('concertForm');
if (concertForm) {
    document.querySelector('.js-new-concert').addEventListener('click', () => {
        concertForm.reset();
        concertForm.id.value = '';
        concertForm.age_limit.value = '0+';
        document.getElementById('concertModalTitle').textContent = 'Новый концерт';
        openModal('concertModal');
    });

    document.querySelectorAll('.js-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const concert = JSON.parse(btn.dataset.concert);
            concertForm.id.value = concert.id;
            concertForm.title.value = concert.title;
            concertForm.artist.value = concert.artist;
            concertForm.genre.value = concert.genre || '';
            concertForm.age_limit.value = concert.age_limit || '0+';
            concertForm.pushkin_card.checked = !!concert.pushkin_card;

            const dt = new Date(concert.concert_date);
            dt.setMinutes(dt.getMinutes() - dt.getTimezoneOffset());
            concertForm.concert_date.value = dt.toISOString().slice(0, 16);

            concertForm.venue.value = concert.venue;
            concertForm.description.value = concert.description || '';
            concertForm.total_tickets.value = concert.total_tickets;

            document.getElementById('concertModalTitle').textContent = 'Редактировать концерт';
            openModal('concertModal');
        });
    });

    concertForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = Object.fromEntries(new FormData(concertForm).entries());

        payload.pushkin_card = concertForm.pushkin_card.checked ? 1 : 0;
        payload.age_limit = concertForm.age_limit.value || '0+';

        const id = payload.id;
        try {
            if (id) {
                await api.put(`/api/concerts/${id}`, payload);
                toast('Концерт обновлен');
            } else {
                await api.post('/api/concerts', payload);
                toast('Концерт добавлен');
            }
            closeModal('concertModal');
            setTimeout(() => window.location.reload(), 800);
        } catch (err) {
            toast(err.message, true);
        }
    });

    document.querySelectorAll('.js-delete-concert').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Удалить концерт и все его брони?')) return;
            try {
                await api.del(`/api/concerts/${btn.dataset.id}`);
                toast('Концерт удален');
                setTimeout(() => window.location.reload(), 800);
            } catch (err) {
                toast(err.message, true);
            }
        });
    });
}