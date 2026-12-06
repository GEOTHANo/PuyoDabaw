@extends('layouts.portal')

@section('title', ($conversation->is_locked ? $conversation->alias : ($conversation->user?->name ?? 'Support')).' | Superadmin')
@section('header_title', 'Support Conversation')

@section('content')
<div class="max-w-5xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('superadmin.support.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Support Inbox
        </a>
        @if(! $conversation->isClosed())
            <form method="POST" action="{{ route('superadmin.support.close', $conversation) }}" onsubmit="return confirm('Close this conversation? The user can still open a new one if needed.');">
                @csrf
                @method('PATCH')
                <button type="submit" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
                    <i class="fa-solid fa-circle-check"></i> Close Conversation
                </button>
            </form>
        @endif
    </div>

    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="w-14 h-14 rounded-full flex items-center justify-center font-bold text-lg shrink-0 {{ $conversation->is_locked ? 'bg-rose-950 border border-rose-800 text-rose-400' : 'bg-[#52796F]/20 border border-[#52796F]/40 text-[#84A98C]' }}">
                @if($conversation->is_locked)
                    <i class="fa-solid fa-lock"></i>
                @else
                    {{ strtoupper(mb_substr($conversation->user?->name ?? $conversation->alias, 0, 1)) }}
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap">
                    @if($conversation->is_locked)
                        <span class="text-base font-bold text-white font-mono">{{ $conversation->alias }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-rose-950 text-rose-400 border-rose-800">
                            <i class="fa-solid fa-lock text-[8px]"></i> Locked Account
                        </span>
                    @else
                        <span class="text-base font-bold text-white">{{ $conversation->user?->name ?? $conversation->alias }}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-sky-950 text-sky-400 border-sky-800">
                            Manager Support
                        </span>
                    @endif

                    @if($conversation->isClosed())
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-slate-800 text-slate-400 border-slate-700">Closed</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-emerald-950 text-emerald-400 border-emerald-800">Open</span>
                    @endif
                </div>

                <div class="mt-1 text-[11px] text-slate-400 space-y-0.5">
                    @if($conversation->is_locked)
                        <div>
                            <i class="fa-solid fa-user text-[9px]"></i>
                            Account owner:
                            <span class="text-slate-200 font-semibold">{{ $conversation->user?->name ?? 'Unknown' }}</span>
                            <span class="text-slate-500">({{ $conversation->locked_account_email ?? $conversation->user?->email }})</span>
                        </div>
                        <div class="text-rose-300">
                            <i class="fa-solid fa-circle-exclamation text-[9px]"></i>
                            Verify identity before unlocking. Ask for a valid ID or business permit in the chat.
                        </div>
                    @else
                        <div>
                            <i class="fa-regular fa-envelope text-[9px]"></i>
                            {{ $conversation->user?->email }}
                        </div>
                    @endif
                    <div class="text-slate-500">
                        <i class="fa-regular fa-clock text-[9px]"></i>
                        Started {{ $conversation->created_at?->format('M d, Y h:i A') }}
                        @if($conversation->last_message_at)
                            &bull; Last message {{ $conversation->last_message_at->diffForHumans() }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2 shrink-0">
                @if($conversation->user)
                    <a href="{{ route('superadmin.managers.show', $conversation->user) }}"
                       class="text-xs font-semibold px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-center transition-all">
                        <i class="fa-solid fa-user-tie text-[10px]"></i> View Manager
                    </a>
                @endif

                @if($conversation->user && $conversation->user->isLocked())
                    <form method="POST" action="{{ route('superadmin.managers.unlock', $conversation->user) }}"
                          onsubmit="return confirm('Unlock this account now? Make sure you have verified the person\'s identity first.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full text-xs font-bold px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white transition-all">
                            <i class="fa-solid fa-lock-open text-[10px]"></i> Unlock Account
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if($conversation->is_locked)
        <div class="p-3.5 rounded-xl bg-slate-900/60 border border-slate-800 text-[11px] text-slate-400">
            <span class="font-bold text-slate-200">Suggested reply:</span>
            "To verify your identity before unlocking, please attach a valid government ID or your business permit and confirm your registered name and business name."
            <button type="button" id="fill-proof-request" class="ml-1 font-bold text-[#84A98C] hover:text-white underline">Insert into chat</button>
        </div>
    @endif

    @include('partials.support-chat', [
        'conversation' => $conversation,
        'viewer' => 'admin',
        'theme' => 'dark',
        'pollUrl' => route('superadmin.support.poll', $conversation),
        'sendUrl' => route('superadmin.support.store', $conversation),
        'title' => $conversation->is_locked ? $conversation->alias : ($conversation->user?->name ?? $conversation->alias),
        'subtitle' => $conversation->is_locked
            ? 'Anonymous locked-account chat'
            : 'Manager support conversation',
        'badge' => $conversation->isClosed() ? 'Closed' : 'Open',
        'placeholder' => 'Reply to this conversation...',
    ])
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fillBtn = document.getElementById('fill-proof-request');
    const input = document.getElementById('sptInput');
    if (!fillBtn || !input) return;

    fillBtn.addEventListener('click', function () {
        input.value = 'To verify your identity before unlocking, please attach a valid government ID or your business permit and confirm your registered name and business name.';
        input.focus();
    });
});
</script>
@endsection
