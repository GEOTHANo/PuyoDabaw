@php
    $chatViewer = $viewer ?? 'renter';
    $chatTheme = $theme ?? 'light';
@endphp

@once
@push('styles')
<style>
    .pdc-chat { --pdc-surface:#ffffff; --pdc-surface-soft:#f5f7f5; --pdc-border:#e3e9e5; --pdc-text:#26332f; --pdc-muted:#64748b; --pdc-mine-bg:#52796f; --pdc-mine-text:#ffffff; --pdc-them-bg:#f5f7f5; --pdc-them-text:#26332f; --pdc-input-bg:#ffffff; --pdc-input-border:#e3e9e5; border-radius:1.5rem; border:1px solid var(--pdc-border); background:var(--pdc-surface); overflow:hidden; }
    .pdc-chat.pdc-dark { --pdc-surface:rgba(15,23,42,0.6); --pdc-surface-soft:#020617; --pdc-border:#1e293b; --pdc-text:#e2e8f0; --pdc-muted:#94a3b8; --pdc-them-bg:#0f172a; --pdc-them-text:#e2e8f0; --pdc-input-bg:#020617; --pdc-input-border:#334155; }
    .pdc-head { display:flex; align-items:center; gap:0.75rem; padding:1rem 1.25rem; border-bottom:1px solid var(--pdc-border); background:var(--pdc-surface-soft); }
    .pdc-avatar { width:2.5rem; height:2.5rem; border-radius:9999px; background:rgba(82,121,111,0.15); border:1px solid rgba(82,121,111,0.35); color:#52796f; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0; }
    .pdc-status { width:0.5rem; height:0.5rem; border-radius:9999px; background:#22c55e; box-shadow:0 0 0 3px rgba(34,197,94,0.18); display:inline-block; }
    .pdc-body { padding:1.1rem; max-height:24rem; min-height:9rem; overflow-y:auto; display:flex; flex-direction:column; gap:0.75rem; background:var(--pdc-surface); }
    .pdc-msg { display:flex; max-width:88%; }
    .pdc-msg.pdc-mine { margin-left:auto; }
    .pdc-bubble { padding:0.6rem 0.85rem; border-radius:1rem; font-size:0.8rem; line-height:1.45; word-break:break-word; }
    .pdc-text { white-space:pre-wrap; }
    .pdc-them .pdc-bubble { background:var(--pdc-them-bg); color:var(--pdc-them-text); border:1px solid var(--pdc-border); border-bottom-left-radius:0.25rem; }
    .pdc-mine .pdc-bubble { background:var(--pdc-mine-bg); color:var(--pdc-mine-text); border-bottom-right-radius:0.25rem; }
    .pdc-meta { font-size:0.6rem; margin-top:0.3rem; color:var(--pdc-muted); }
    .pdc-mine .pdc-bubble .pdc-meta { color:rgba(255,255,255,0.75); }
    .pdc-empty { text-align:center; color:var(--pdc-muted); font-size:0.75rem; padding:1.75rem 0.5rem; }
    .pdc-form { border-top:1px solid var(--pdc-border); padding:0.75rem; background:var(--pdc-surface-soft); display:flex; gap:0.5rem; align-items:flex-end; }
    .pdc-textarea { flex:1; resize:none; border:1px solid var(--pdc-input-border); background:var(--pdc-input-bg); color:var(--pdc-text); border-radius:0.85rem; padding:0.6rem 0.75rem; font-size:0.8rem; outline:none; max-height:8rem; font-family:inherit; }
    .pdc-textarea:focus { border-color:#52796f; box-shadow:0 0 0 2px rgba(82,121,111,0.2); }
    .pdc-send { background:#52796f; color:#fff; border:none; border-radius:0.85rem; width:2.6rem; height:2.6rem; display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0; transition:background 0.15s ease; }
    .pdc-send:hover { background:#416259; }
    .pdc-send:disabled { opacity:0.5; cursor:not-allowed; }
</style>
@endpush
@endonce

<div class="pdc-chat {{ $chatTheme === 'dark' ? 'pdc-dark' : '' }}"
     id="pdcChat"
     data-viewer="{{ $chatViewer }}"
     data-poll-url="{{ $pollUrl }}"
     data-send-url="{{ $sendUrl }}">

    <div class="pdc-head">
        <div class="pdc-avatar">{{ mb_strtoupper(mb_substr($counterpartName, 0, 1)) }}</div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold truncate" style="color:var(--pdc-text)">{{ $counterpartName }}</span>
                <span class="pdc-status" title="Active reservation"></span>
            </div>
            <div class="text-[11px] truncate" style="color:var(--pdc-muted)">
                {{ $counterpartSubtitle ?? ('Reservation #' . $booking->booking_reference) }}
            </div>
        </div>
        <span class="text-[10px] font-mono font-bold px-2 py-1 rounded-lg shrink-0" style="background:var(--pdc-surface);color:var(--pdc-muted);border:1px solid var(--pdc-border)">#{{ $booking->booking_reference }}</span>
    </div>

    <div class="pdc-body" id="pdcBody">
        @include('partials.booking-chat-messages', ['booking' => $booking, 'viewer' => $chatViewer])
    </div>

    <form class="pdc-form" id="pdcForm" autocomplete="off">
        @csrf
        <textarea id="pdcInput" class="pdc-textarea" rows="1" maxlength="2000"
                  placeholder="{{ $chatViewer === 'renter' ? 'Message your host...' : 'Message your guest...' }}"></textarea>
        <button type="submit" id="pdcSend" class="pdc-send" aria-label="Send message">
            <i class="fa-solid fa-paper-plane text-sm"></i>
        </button>
    </form>
</div>

@once
@push('scripts')
<script>
(function () {
    function initBookingChat() {
        const root = document.getElementById('pdcChat');
        if (!root || root.dataset.pdcInit === '1') return;
        root.dataset.pdcInit = '1';

        const body = document.getElementById('pdcBody');
        const form = document.getElementById('pdcForm');
        const input = document.getElementById('pdcInput');
        const sendBtn = document.getElementById('pdcSend');
        const tokenInput = form.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : '';
        const pollUrl = root.dataset.pollUrl;
        const sendUrl = root.dataset.sendUrl;

        function escapeHtml(value) {
            return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function render(messages) {
            if (!messages || !messages.length) {
                body.innerHTML = '<div class="pdc-empty">No messages yet. Start the conversation.</div>';
                return;
            }
            body.innerHTML = messages.map(function (m) {
                const label = m.is_renter
                    ? escapeHtml(m.sender_name) + ' \u2022 #' + escapeHtml(m.reference)
                    : escapeHtml(m.sender_name) + ' (Host)';
                return '<div class="pdc-msg ' + (m.is_mine ? 'pdc-mine' : 'pdc-them') + '">' +
                    '<div class="pdc-bubble"><span class="pdc-text">' + escapeHtml(m.body) + '</span>' +
                    '<div class="pdc-meta">' + label + ' \u00b7 ' + escapeHtml(m.time || '') + '</div>' +
                    '</div></div>';
            }).join('');
            body.scrollTop = body.scrollHeight;
        }

        async function refresh() {
            try {
                const res = await fetch(pollUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data && Array.isArray(data.messages)) render(data.messages);
            } catch (e) { /* silent - retry on next tick */ }
        }

        async function send() {
            const text = input.value.trim();
            if (!text) return;
            input.value = '';
            input.style.height = 'auto';
            if (sendBtn) sendBtn.disabled = true;
            try {
                const res = await fetch(sendUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ body: text }),
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && Array.isArray(data.messages)) render(data.messages);
                } else {
                    await refresh();
                }
            } catch (e) {
                await refresh();
            } finally {
                if (sendBtn) sendBtn.disabled = false;
                input.focus();
            }
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            send();
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                send();
            }
        });

        input.addEventListener('input', function () {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 128) + 'px';
        });

        body.scrollTop = body.scrollHeight;
        refresh();
        setInterval(refresh, 6000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBookingChat);
    } else {
        initBookingChat();
    }
})();
</script>
@endpush
@endonce
