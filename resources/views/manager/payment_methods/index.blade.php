@extends('layouts.portal')

@section('title', 'QR & Payment Methods - Airbnb')
@section('header_title', 'Manager QR & Payment Methods')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Configured Payment Methods</h1>
            <p class="text-xs text-slate-400 mt-0.5">Register GCash, Maya, QR Ph, or bank transfer options. Each method can have its own QR code image.</p>
        </div>

        <a href="{{ route('manager.payment-methods.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-950 transition-all shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Add Payment Method</span>
        </a>
    </div>

    @if($methods->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($methods as $method)
                <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 flex flex-col justify-between space-y-4">
                    
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 text-rose-400 flex items-center justify-center font-bold text-lg">
                                    <i class="fa-solid fa-qrcode"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white text-sm">{{ $method->method_name }}</h3>
                                    <span class="text-[10px] text-slate-400 font-mono">ID: #{{ $method->id }}</span>
                                </div>
                            </div>

                            <!-- Toggle Status Form -->
                            <form method="POST" action="{{ route('manager.payment-methods.toggle', $method) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider cursor-pointer transition-colors {{ $method->status === 'active' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800 hover:bg-emerald-900' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700' }}">
                                    {{ $method->status }}
                                </button>
                            </form>
                        </div>

                        <!-- QR Preview Box -->
                        <div class="p-4 bg-slate-950 rounded-xl border border-slate-800 flex items-center gap-4 mb-4">
                            <div class="w-20 h-20 bg-white rounded-lg p-1 shrink-0 flex items-center justify-center overflow-hidden">
                                @if($method->qr_code_url)
                                    <img src="{{ $method->qr_code_url }}" alt="QR" class="w-full h-full object-contain">
                                @else
                                    <i class="fa-solid fa-qrcode text-3xl text-slate-300"></i>
                                @endif
                            </div>
                            <div class="text-xs space-y-1 overflow-hidden">
                                <div class="text-slate-400 text-[10px] uppercase font-bold">Account Name</div>
                                <div class="font-semibold text-slate-200 truncate">{{ $method->account_name ?: 'N/A' }}</div>
                                <div class="text-slate-400 text-[10px] uppercase font-bold pt-1">Account / Phone</div>
                                <div class="font-mono font-bold text-rose-400 text-xs">{{ $method->account_number ?: 'N/A' }}</div>
                            </div>
                        </div>

                        @if($method->instructions)
                            <div class="text-xs text-slate-400 bg-slate-950/40 p-3 rounded-xl border border-slate-800/80 leading-relaxed text-[11px]">
                                {{ $method->instructions }}
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                        <span class="text-slate-500 text-[11px]">
                            Used in {{ $method->payments()->count() }} payments
                        </span>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('manager.payment-methods.edit', $method) }}" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-colors" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <form method="POST" action="{{ route('manager.payment-methods.destroy', $method) }}" data-confirm="Delete this payment method?" onsubmit="return showConfirmModal(this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 transition-colors cursor-pointer" title="Delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="p-16 text-center text-slate-400 text-xs bg-slate-900/60 rounded-2xl border border-slate-800">
            <i class="fa-solid fa-qrcode text-4xl mb-3 text-slate-600 block"></i>
            <h3 class="text-sm font-bold text-white mb-1">No payment methods configured</h3>
            <p class="mb-4">Add your GCash, Maya, QR Ph, or bank account details so renters can pay for bookings.</p>
            <a href="{{ route('manager.payment-methods.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold">
                <i class="fa-solid fa-plus"></i> Add Payment Method
            </a>
        </div>
    @endif

</div>
@endsection
