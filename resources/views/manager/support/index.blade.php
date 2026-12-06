@extends('layouts.portal')

@section('title', 'Support - Puyo Dabaw')
@section('header_title', 'Direct Support')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-headset text-[#84A98C]"></i> Superadmin Support
            </h1>
            <p class="text-xs text-slate-400 mt-1">Message the superadmin directly about your account, verification, or listings. This channel stays available even before your host credentials are verified.</p>
        </div>
        <span class="text-[11px] font-semibold text-slate-400 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 shrink-0">
            Conversation {{ $conversation->alias }}
        </span>
    </div>

    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 flex items-start gap-3">
        <i class="fa-solid fa-circle-info text-[#84A98C] mt-0.5"></i>
        <p class="text-[11px] text-slate-400 leading-relaxed">
            The superadmin sees this conversation under your manager account. Responses usually arrive during office hours.
            You can attach a valid ID, business permit, or screenshot when it helps explain your concern.
        </p>
    </div>

    @include('partials.support-chat', [
        'conversation' => $conversation,
        'viewer' => 'manager',
        'theme' => 'dark',
        'pollUrl' => route('manager.support.poll'),
        'sendUrl' => route('manager.support.store'),
        'title' => 'Superadmin Support',
        'subtitle' => 'Conversation '.$conversation->alias,
        'badge' => $conversation->isClosed() ? 'Closed' : 'Open',
        'placeholder' => 'Message the superadmin...',
    ])
</div>
@endsection
