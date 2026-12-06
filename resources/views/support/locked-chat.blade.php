@extends('layouts.app')

@section('title', 'Recovery Chat | Puyo Dabaw')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 sm:py-10">
    <div class="mb-5">
        <a href="{{ route('login') }}" class="text-xs font-bold text-[#52796F] hover:text-[#416259] hover:underline inline-flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left text-[10px]"></i>
            <span>Back to sign in</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E3E9E5] shadow-[0_4px_24px_rgba(38,51,47,0.06)] p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <div>
                <h1 class="text-lg font-extrabold text-[#26332F] tracking-tight flex items-center gap-2">
                    <i class="fa-solid fa-lock text-rose-500 text-sm"></i>
                    Locked Account Recovery Chat
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    You are chatting as <span class="font-bold text-[#52796F]">{{ $conversation->alias }}</span>
                    for the locked account <span class="font-semibold text-[#26332F]">{{ $conversation->locked_account_email }}</span>.
                </p>
            </div>
            @if($conversation->isClosed())
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-500 border border-slate-200 shrink-0">
                    <i class="fa-solid fa-circle-check"></i> Closed
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                    <i class="fa-solid fa-circle text-[6px]"></i> Open
                </span>
            @endif
        </div>

        <div class="mb-4 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] leading-relaxed">
            <div class="flex items-start gap-2">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 mt-0.5"></i>
                <div>
                    <span class="font-bold">Keep this link private.</span>
                    Anyone with this link can read and reply to this conversation. Bookmark it so you can return; the superadmin may ask for a valid ID or business permit before unlocking your account.
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="recovery-link" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Your private chat link</label>
            <div class="flex gap-2">
                <input id="recovery-link" type="text" readonly value="{{ route('locked.support.chat', $conversation->access_token) }}"
                       class="flex-1 min-w-0 rounded-lg border border-[#E3E9E5] bg-[#F5F7F5] px-3 py-2 text-[11px] text-slate-600 font-mono">
                <button type="button" id="copy-recovery-link"
                        class="px-3 py-2 rounded-lg bg-[#52796F] hover:bg-[#416259] text-white text-[11px] font-bold transition-all shrink-0">
                    <i class="fa-regular fa-copy"></i> Copy
                </button>
            </div>
        </div>

        @include('partials.support-chat', [
            'conversation' => $conversation,
            'viewer' => 'manager',
            'theme' => 'light',
            'pollUrl' => route('locked.support.poll', $conversation->access_token),
            'sendUrl' => route('locked.support.store', $conversation->access_token),
            'title' => 'Superadmin Support',
            'subtitle' => 'Replying as '.$conversation->alias,
            'badge' => $conversation->alias,
            'placeholder' => 'Type your reply or attach proof...',
        ])
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('copy-recovery-link');
    const input = document.getElementById('recovery-link');
    if (!btn || !input) return;

    btn.addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(input.value);
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
            setTimeout(function () { btn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy'; }, 2000);
        } catch (e) {
            input.select();
            document.execCommand('copy');
        }
    });
});
</script>
@endsection
