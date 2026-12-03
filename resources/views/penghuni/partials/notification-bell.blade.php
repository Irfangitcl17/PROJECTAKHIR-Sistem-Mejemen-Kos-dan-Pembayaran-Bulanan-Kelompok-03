@php
    $notifUser = auth()->user();
    $initialUnread = $notifUser ? $notifUser->unreadNotifications()->count() : 0;
@endphp

@once
<style>
    .kh-notif-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .kh-notif-btn {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 50%;
        border: 1px solid rgba(27, 85, 104, .16);
        background: #FFFFFF;
        color: #1B5568;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        position: relative;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease;
    }

    .kh-notif-btn:hover {
        background: #EEF6F7;
        border-color: #289698;
    }

    .kh-notif-count {
        position: absolute;
        top: -4px;
        right: -4px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #F48120;
        color: #FFFFFF;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .kh-notif-count[hidden] {
        display: none !important;
    }

    .kh-notif-panel {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        width: 330px;
        max-width: calc(100vw - 24px);
        background: #FFFFFF;
        border: 1px solid rgba(27, 85, 104, .14);
        border-radius: 14px;
        box-shadow: 0 16px 40px rgba(27, 85, 104, .16);
        overflow: hidden;
        z-index: 1200;
        text-align: left;
    }

    .kh-notif-panel.open {
        display: block;
    }

    .kh-notif-head {
        padding: 13px 16px;
        border-bottom: 1px solid rgba(27, 85, 104, .10);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #1B5568;
    }

    .kh-notif-head button {
        border: none;
        background: none;
        color: #289698;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .kh-notif-head button:hover {
        color: #F48120;
    }

    .kh-notif-list {
        max-height: 320px;
        overflow-y: auto;
    }

    .kh-notif-item {
        display: flex;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(27, 85, 104, .07);
        font-size: 12.5px;
        text-decoration: none;
        color: #1B5568;
        transition: background .15s ease;
    }

    .kh-notif-item:hover {
        background: #F4F8F9;
    }

    .kh-notif-item.unread {
        background: rgba(58, 184, 186, .10);
    }

    .kh-notif-empty {
        padding: 20px;
        text-align: center;
        font-size: 12.5px;
        color: #527482;
    }

    @media (max-width: 600px) {
        .kh-notif-panel {
            right: -40px;
            width: min(320px, calc(100vw - 24px));
        }
    }
</style>
@endonce

<div class="kh-notif-wrap">
    <button
        class="kh-notif-btn"
        type="button"
        id="notificationToggle"
        aria-label="Buka notifikasi"
        aria-expanded="false"
        aria-controls="notificationPanel"
    >
        <i class="bi bi-bell"></i>
        <span class="kh-notif-count" id="notificationCount" {{ $initialUnread <= 0 ? 'hidden' : '' }}>
            {{ $initialUnread > 99 ? '99+' : $initialUnread }}
        </span>
    </button>

    <section class="kh-notif-panel" id="notificationPanel" aria-label="Daftar notifikasi">
        <div class="kh-notif-head">
            <strong>Notifikasi</strong>
            <button type="button" id="markAllNotificationsRead">Tandai semua dibaca</button>
        </div>
        <div class="kh-notif-list" id="notificationList">
            <div class="kh-notif-empty">Memuat notifikasi...</div>
        </div>
    </section>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('notificationToggle');
    const panel = document.getElementById('notificationPanel');
    const listEl = document.getElementById('notificationList');
    const countEl = document.getElementById('notificationCount');
    const markAllBtn = document.getElementById('markAllNotificationsRead');
    const dashUnreadEl = document.getElementById('dashboardUnreadCount');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    if (!toggleBtn || !panel || !listEl || !countEl) return;

    const indexUrl = @json(route('penghuni.notifications.index'));
    const readAllUrl = @json(route('penghuni.notifications.read-all'));
    const readBaseUrl = @json(url('/penghuni/notifications'));

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' })[c]);
    }

    function syncCount(count) {
        const n = Math.max(0, Number(count || 0));
        countEl.textContent = n > 99 ? '99+' : String(n);
        countEl.hidden = n <= 0;
        if (dashUnreadEl) {
            dashUnreadEl.textContent = String(n);
        }
    }

    async function loadNotifications() {
        try {
            const res = await fetch(indexUrl, { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            syncCount(data.unread_count ?? 0);
            const items = Array.isArray(data.notifications) ? data.notifications : [];
            if (!items.length) {
                listEl.innerHTML = '<div class="kh-notif-empty">Belum ada notifikasi.</div>';
                return;
            }
            listEl.innerHTML = items.map(item => `
                <a href="${esc(item.url || '#')}"
                   class="kh-notif-item ${item.read ? '' : 'unread'}"
                   data-notif-id="${esc(item.id)}"
                   data-notif-read="${item.read ? '1' : '0'}">
                    <i class="bi ${esc(item.icon || 'bi-bell')}" style="color:#289698;font-size:16px;flex-shrink:0;margin-top:2px;"></i>
                    <div style="min-width:0;">
                        <strong style="display:block;color:#1B5568;line-height:1.3;">${esc(item.title || 'Notifikasi')}</strong>
                        <span style="display:block;color:#527482;margin-top:2px;line-height:1.4;">${esc(item.message || '')}</span>
                        ${item.created_at ? `<small style="display:block;color:#6D8C98;margin-top:4px;font-size:11px;">${esc(item.created_at)}</small>` : ''}
                    </div>
                </a>
            `).join('');
        } catch (_) {}
    }

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !panel.classList.contains('open');
        panel.classList.toggle('open', willOpen);
        toggleBtn.setAttribute('aria-expanded', String(willOpen));
        if (willOpen) loadNotifications();
    });

    listEl.addEventListener('click', async (e) => {
        const link = e.target.closest('.kh-notif-item');
        if (!link) return;
        const id = link.dataset.notifId;
        if (id && link.dataset.notifRead !== '1') {
            e.preventDefault();
            try {
                await fetch(`${readBaseUrl}/${encodeURIComponent(id)}/read`, {
                    method: 'PATCH',
                    headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' }
                });
            } catch (_) {}
            window.location.href = link.getAttribute('href') || '#';
        }
    });

    markAllBtn?.addEventListener('click', async () => {
        try {
            await fetch(readAllUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' }
            });
            loadNotifications();
        } catch (_) {}
    });

    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !toggleBtn.contains(e.target)) {
            panel.classList.remove('open');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });

    loadNotifications();
});
</script>
@endonce
