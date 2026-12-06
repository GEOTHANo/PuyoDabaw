@php
    $chatViewer = $viewer ?? 'manager';
    $chatTheme = $theme ?? 'dark';
    $allowAttachment = $allowAttachment ?? true;
    $chatPlaceholder = $placeholder ?? ($chatViewer === 'admin' ? 'Reply to this conversation...' : 'Message the superadmin...');
@endphp

@once
@push('styles')
<style>
    .spt-chat { --spt-surface:#ffffff; --spt-surface-soft:#f5f7f5; --spt-border:#e3e9e5; --spt-text:#26332f; --spt-muted:#64748b; --spt-mine-bg:#52796f; --spt-mine-text:#ffffff; --spt-them-bg:#f5f7f5; --spt-them-text:#26332f; --spt-input-bg:#ffffff; --spt-input-border:#e3e9e5; border-radius:1.25rem; border:1px solid var(--spt-border); background:var(--spt-surface); overflow:hidden; }
    .spt-chat.spt-dark { --spt-surface:rgba(15,23,42,0.6); --spt-surface-soft:#020617; --spt-border:#1e293b; --spt-text:#e2e8f0; --spt-muted:#94a3b8; --spt-them-bg:#0f172a; --spt-them-text:#e2e8f0; --spt-input-bg:#020617; --spt-input-border:#334155; }
    .spt-head { display:flex; align-items:center; gap:0.75rem; padding:0.9rem 1.1rem; border-bottom:1px solid var(--spt-border); background:var(--spt-surface-soft); }
    .spt-avatar { width:2.4rem; height:2.4rem; border-radius:9999px; background:rgba(82,121,111,0.15); border:1px solid rgba(82,121,111,0.35); color:#52796f; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0; }
    .spt-body { padding:1rem; height:22rem; overflow-y:auto; display:flex; flex-direction:column; gap:0.65rem; background:var(--spt-surface); }
    .spt-msg { display:flex; max-width:88%; }
    .spt-msg.spt-mine { margin-left:auto; }
    .spt-bubble { padding:0.55rem 0.8rem; border-radius:0.9rem; font-size:0.78rem; line-height:1.45; word-break:break-word; }
    .spt-text { white-space:pre-wrap; }
    .spt-them .spt-bubble { background:var(--spt-them-bg); color:var(--spt-them-text); border:1px solid var(--spt-border); border-bottom-left-radius:0.2rem; }
    .spt-mine .spt-bubble { background:var(--spt-mine-bg); color:var(--spt-mine-text); border-bottom-right-radius:0.2rem; }
    .spt-meta { font-size:0.58rem; margin-top:0.25rem; color:var(--spt-muted); }
    .spt-mine .spt-bubble .spt-meta { color:rgba(255,255,255,0.78); }
    .spt-attach { margin-top:0.4rem; }
    .spt-attach a, .spt-attach span { display:inline-flex; align-items:center; gap:0.35rem; font-size:0.68rem; font-weight:600; text-decoration:underline; }
    .spt-empty { text-align:center; color:var(--spt-muted); font-size:0.75rem; padding:2rem 0.5rem; }
    .spt-form { border-top:1px solid var(--spt-border); padding:0.7rem; background:var(--spt-surface-soft); display:flex; gap:0.5rem; align-items:flex-end; }
    .spt-textarea { flex:1; resize:none; border:1px solid var(--spt-input-border); background:var(--spt-input-bg); color:var(--spt-text); border-radius:0.8rem; padding:0.55rem 0.7rem; font-size:0.78rem; outline:none; max-height:7rem; font-family:inherit; }
    .spt-textarea:focus { border-color:#52796f; box-shadow:0 0 0 2px rgba(82,121,111,0.2); }
    .spt-tools { display:flex; flex-direction:column; gap:0.4rem; align-items:center; }
    .spt-file { display:none; }
    .spt-attach-btn { width:2.4rem; height:2.4rem; border-radius:0.8rem; border:1px solid var(--spt-input-border); background:var(--spt-input-bg); color:var(--spt-muted); display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0; transition:all 0.15s ease; }
    .spt-attach-btn:hover { color:#52796f; border-color:#52796f; }
    .spt-send { background:#52796f; color:#fff; border:none; border-radius:0.8rem; width:2.4rem; height:2.4rem; display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0; transition:background 0.15s ease; }
    .spt-send:hover { background:#416259; }
    .spt-send:disabled { opacity:0.5; cursor:not-allowed; }
    .spt-file-name { font-size:0.62rem; color:#52796f; font-weight:700; max-width:7rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
</style>
@endpush
@endonce

<div class="spt-chat {{ $chatTheme === 'dark' ? 'spt-dark' : '' }}"
     id="sptChat"
     data-viewer="{{ $chatViewer }}"
     data-poll-url="{{ $pollUrl }}"
     data-send-url="{{ $sendUrl }}">

    <div class="spt-head">
        <div class="spt-avatar">{{ mb_strtoupper(mb_substr($title, 0, 1)) }}</div>
        <div class="flex-1 min-w-0">
            <div class="text-sm font-bold truncate" style="color:var(--spt-text)">{{ $title }}</div>
            <div class="text-[11px] truncate" style="color:var(--spt-muted)">{{ $subtitle }}</div>
        </div>
        @if(! empty($badge))
            <span class="text-[10px] font-bold px-2 py-1 rounded-lg shrink-0" style="background:var(--spt-surface);color:var(--spt-muted);border:1px solid var(--spt-border)">{{ $badge }}</span>
        @endif
    </div>

    <div class="spt-body" id="sptBody">
        @include('partials.support-chat-messages', ['conversation' => $conversation, 'viewer' => $chatViewer])
    </div>

    <form class="spt-form" id="sptForm" autocomplete="off">
        @csrf
        <textarea id="sptInput" class="spt-textarea" rows="1" maxlength="2000" placeholder="{{ $chatPlaceholder }}"></textarea>
        <div class="spt-tools">
            @if($allowAttachment)
                <input type="file" id="sptFile" name="attachment" class="spt-file" accept=".pdf,.jpg,.jpeg,.png,.webp">
                <label for="sptFile" class="spt-attach-btn" title="Attach ID or proof">
                    <i class="fa-solid fa-paperclip text-xs"></i>
                </label>
                <span id="sptFileName" class="spt-file-name" hidden></span>
            @endif
            <button type="submit" id="sptSend" class="spt-send" aria-label="Send message">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </div>
    </form>
</div>

@once
@push('scripts')
<script>
(function () {
    function initSupportChat() {
        const root = document.getElementById('sptChat');
        if (!root || root.dataset.sptInit === '1') return;
        root.dataset.sptInit = '1';

        const body = document.getElementById('sptBody');
        const form = document.getElementById('sptForm');
        const input = document.getElementById('sptInput');
        const sendBtn = document.getElementById('sptSend');
        const fileInput = document.getElementById('sptFile');
        const fileName = document.getElementById('sptFileName');
        const tokenInput = form.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : '';
        const pollUrl = root.dataset.pollUrl;
        const sendUrl = root.dataset.sendUrl;

        function escapeHtml(value) {
            return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function attachmentHtml(m) {
            if (!m.attachment_name) return '';
            const icon = '<i class="fa-solid fa-paperclip"></i>';
            if (m.attachment_url) {
                return '<div class="spt-attach"><a href="' + escapeHtml(m.attachment_url) + '" target="_blank" rel="noopener">' + icon + ' ' + escapeHtml(m.attachment_name) + '</a></div>';
            }
            return '<div class="spt-attach"><span>' + icon + ' ' + escapeHtml(m.attachment_name) + '</span></div>';
        }

        function render(messages) {
            if (!messages || !messages.length) {
                body.innerHTML = '<div class="spt-empty">No messages yet. Start the conversation.</div>';
                return;
            }
            body.innerHTML = messages.map(function (m) {
                const text = m.body ? '<span class="spt-text">' + escapeHtml(m.body) + '</span>' : '';
                const meta = escapeHtml(m.sender_name) + ' \u00b7 ' + escapeHtml(m.time || '');
                return '<div class="spt-msg ' + (m.is_mine ? 'spt-mine' : 'spt-them') + '">' +
                    '<div class="spt-bubble">' + text + attachmentHtml(m) +
                    '<div class="spt-meta">' + meta + '</div>' +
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
            } catch (e) { /* retry on next tick */ }
        }

        async function send() {
            const text = input.value.trim();
            const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
            if (!text && !hasFile) return;

            const formData = new FormData();
            formData.append('body', text);
            if (hasFile) formData.append('attachment', fileInput.files[0]);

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
                    },
                    credentials: 'same-origin',
                    body: formData,
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && Array.isArray(data.messages)) render(data.messages);
                    if (fileInput) fileInput.value = '';
                    if (fileName) { fileName.hidden = true; fileName.textContent = ''; }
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
            input.style.height = Math.min(input.scrollHeight, 112) + 'px';
        });

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                if (!fileName) return;
                if (fileInput.files && fileInput.files.length) {
                    fileName.hidden = false;
                    fileName.textContent = fileInput.files[0].name;
                } else {
                    fileName.hidden = true;
                    fileName.textContent = '';
                }
            });
        }

        body.scrollTop = body.scrollHeight;
        refresh();
        setInterval(refresh, 5000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSupportChat);
    } else {
        initSupportChat();
    }
})();
</script>
@endpush
@endonce
