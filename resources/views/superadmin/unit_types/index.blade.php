@extends('layouts.portal')

@section('title', 'Property Categories - Superadmin')
@section('header_title', 'Property Types & Categories')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Rental Categories</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manage property classifications available to managers when listing properties.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Category List -->
        <div class="lg:col-span-2 bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
            <div class="p-6 border-b border-slate-800">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Active Categories ({{ $types->count() }})</h3>
            </div>

            <div class="divide-y divide-slate-800">
                @foreach($types as $type)
                    <div class="p-4 px-6 flex items-center justify-between hover:bg-slate-800/30 transition-colors">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-white text-sm">{{ $type->type_name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $type->is_active ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $type->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $type->description ?: 'No description provided.' }}</p>
                            <span class="text-[10px] text-slate-500 font-medium">Assigned to {{ $type->units_count }} active properties</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Toggle Active Form -->
                            <form method="POST" action="{{ route('superadmin.unit-types.toggle', $type) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs transition-colors" title="{{ $type->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fa-solid {{ $type->is_active ? 'fa-toggle-on text-emerald-400' : 'fa-toggle-off text-slate-500' }}"></i>
                                </button>
                            </form>

                            <!-- Safe Delete Form -->
                            <form method="POST" action="{{ route('superadmin.unit-types.destroy', $type) }}" data-confirm="Delete this category? Properties assigned to it will prevent deletion." onsubmit="return showConfirmModal(this)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 text-xs transition-colors cursor-pointer" title="Delete Category">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Add New Category Card -->
        <div class="lg:col-span-1">
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-400 flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add New Category
                </h3>

                <form method="POST" action="{{ route('superadmin.unit-types.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="type_name" class="block text-xs font-semibold text-slate-300 mb-1">Category Name *</label>
                        <input type="text" id="type_name" name="type_name" required value="{{ old('type_name') }}" placeholder="e.g. Glamping Tent, Houseboat" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Description (Optional)</label>
                        <textarea id="description" name="description" rows="3" placeholder="Briefly describe what stays belong in this category..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded border-slate-700 bg-slate-950 text-indigo-600 focus:ring-indigo-500">
                        <label for="is_active" class="text-xs text-slate-300">Set active immediately</label>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                        Save Category
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
