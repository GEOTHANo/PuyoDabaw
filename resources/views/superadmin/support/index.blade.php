@extends('layouts.portal')

@section('title', 'Support Inbox | Superadmin')
@section('header_title', 'Support Inbox')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-headset text-[#84A98C]"></i> Support Inbox
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">Recovery chats from locked accounts and direct messages from host managers. Locked users are shown by private alias only.</p>
        </div>
        <span class="text-xs font-semibold text-slate-400 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 shrink-0">
            {{ $conversations->total() }} {{ \Illuminate\Support\Str::plural('conversation', $conversations->total()) }}
        </span>
    </div>

    <form method="GET" action="{{ route('superadmin.support.index') }}" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-4 sm:p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <div>
                <label for="type" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Conversation Type</label>
                <select id="type" name="type" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
                    <option value="">All conversations</option>
                    <option value="locked" @selected(request('type') === 'locked')>Locked account recovery</option>
                    <option value="manager" @selected(request('type') === 'manager')>Manager support</option>
                </select>
            </div>
            <div>
                <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Status</label>
                <select id="status" name="status" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
                    <option value="">All statuses</option>
                    <option value="open" @selected(request('status') === 'open')>Open</option>
                    <option value="closed" @selected(request('status') === 'closed')>Closed</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold transition-all">
                    <i class="fa-solid fa-filter text-[10px]"></i> Apply Filters
                </button>
                <a href="{{ route('superadmin.support.index') }}" class="py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-all">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @forelse($conversations as $conversation)
            <a href="{{ route('superadmin.support.show', $conversation) }}"
               class="flex items-center gap-4 px-4 sm:px-5 py-4 border-b border-slate-800 last:border-b-0 hover:bg-slate-900 transition-colors">
                @php
                    $label = $conversation->displayLabel();
                    $initial = strtoupper(mb_substr($label, 0, 1));
                @endphp
                <div class="w-11 h-11 rounded-full flex items-center justify-center font-bold shrink-0 {{ $conversation->is_locked ? 'bg-rose-950 border border-rose-800 text-rose-400' : 'bg-[#52796F]/20 border border-[#52796F]/40 text-[#84A98C]' }}">
                    {{ $initial }}
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($conversation->is_locked)
                            <span class="text-sm font-bold text-white font-mono">{{ $conversation->alias }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-rose-950 text-rose-400 border-rose-800">
                                <i class="fa-solid fa-lock text-[8px]"></i> Locked
                            </span>
                        @else
                            <span class="text-sm font-bold text-white">{{ $conversation->user?->name ?? $conversation->alias }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-sky-950 text-sky-400 border-sky-800">
                                Manager
                            </span>
                        @endif

                        @if($conversation->isClosed())
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-slate-800 text-slate-400 border-slate-700">Closed</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border bg-emerald-950 text-emerald-400 border-emerald-800">Open</span>
                        @endif
                    </div>
                    <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                        @if($conversation->is_locked)
                            Locked account: <span class="text-slate-300">{{ $conversation->locked_account_email }}</span>
                        @else
                            {{ $conversation->user?->email }}
                        @endif
                    </div>
                </div>

                <div class="text-right shrink-0">
                    @if($conversation->unread_count > 0)
                        <span class="inline-flex min-w-6 h-6 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold items-center justify-center">
                            {{ $conversation->unread_count > 99 ? '99+' : $conversation->unread_count }}
                        </span>
                    @else
                        <span class="text-[10px] text-slate-500">No unread</span>
                    @endif
                    <div class="text-[10px] text-slate-500 mt-1">
                        {{ ($conversation->last_message_at ?? $conversation->updated_at)?->diffForHumans() }}
                    </div>
                </div>

                <i class="fa-solid fa-chevron-right text-slate-600 text-xs shrink-0"></i>
            </a>
        @empty
            <div class="text-center py-16">
                <i class="fa-regular fa-comments text-4xl text-slate-700 mb-3"></i>
                <p class="text-sm font-semibold text-slate-300">No support conversations yet</p>
                <p class="text-xs text-slate-500 mt-1">Locked accounts and managers will appear here when they reach out.</p>
            </div>
        @endforelse
    </div>

    @if($conversations->hasPages())
        <div>{{ $conversations->links() }}</div>
    @endif
</div>
@endsection
