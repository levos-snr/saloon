{{-- FILE PATH: resources/views/customer/appointment/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Book Appointment')
@section('content')

<div class="mb-8">
    <p class="text-xs tracking-widest text-stone-400 uppercase mb-1">Book</p>
    <h1 class="font-['Cormorant_Garamond'] text-4xl font-semibold">New Appointment</h1>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-stone-100 shadow-sm overflow-hidden">
        <div class="px-8 py-5 border-b border-stone-100">
            <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold">Appointment Details</h3>
            <p class="text-xs text-stone-400 mt-1">Fill in the details below to book your appointment.</p>
        </div>

        <form method="POST" action="{{ route('customer.appointments.store') }}" class="px-8 py-6 space-y-5">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            {{-- Service Category --}}
            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Service Category</label>
                <select name="service_category" id="service_category"
                        class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors bg-white">
                    <option value="">— Select Category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->Cat_id }}" {{ old('service_category') == $cat->Cat_id ? 'selected' : '' }}>
                            {{ $cat->Cat_name }}
                        </option>
                    @endforeach
                </select>
                @error('service_category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Service Subcategory --}}
            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Service</label>
                <select name="service" id="service"
                        class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors bg-white">
                    <option value="">— Select service category first —</option>
                    @foreach($categories as $cat)
                        @foreach($cat->serviceSubcategories as $sub)
                            <option value="{{ $sub->ser_cat_id }}"
                                    data-cat="{{ $cat->Cat_id }}"
                                    data-price="₹{{ $sub->ser_cat_price }}"
                                    {{ old('service') == $sub->ser_cat_id ? 'selected' : '' }}>
                                {{ $sub->ser_cat_name }} — ₹{{ $sub->ser_cat_price }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
                @error('service') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Staff --}}
            <div>
                <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Preferred Staff</label>
                <select name="staff"
                        class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors bg-white">
                    <option value="">— Any Available Staff —</option>
                    @isset($staff)
                        @foreach($staff as $s)
                            <option value="{{ $s->Reg_id }}" {{ old('staff') == $s->Reg_id ? 'selected' : '' }}>
                                {{ $s->F_name }} {{ $s->L_name }}
                            </option>
                        @endforeach
                    @endisset
                </select>
                @error('staff') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Date & Time --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Date</label>
                    <input type="date" name="date" value="{{ old('date') }}"
                           min="{{ now()->addDay()->format('Y-m-d') }}"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
                    @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest text-stone-400 mb-1.5">Time</label>
                    <input type="time" name="time" value="{{ old('time') }}"
                           class="w-full border border-stone-200 rounded-xl px-4 py-2.5 text-sm text-stone-800 focus:border-amber-400 outline-none transition-colors">
                    @error('time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit"
                        class="bg-stone-900 hover:bg-stone-700 text-white text-sm font-medium px-6 py-2.5 rounded-xl transition-colors">
                    Book Appointment
                </button>
                <a href="{{ route('customer.appointments.view') }}"
                   class="text-sm text-stone-500 hover:text-stone-700 transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
// Filter services by category
const catSelect  = document.getElementById('service_category');
const svcSelect  = document.getElementById('service');
const allOptions = Array.from(svcSelect.querySelectorAll('option[data-cat]'));

catSelect.addEventListener('change', function () {
    const chosen = this.value;
    svcSelect.innerHTML = '<option value="">— Select a service —</option>';
    allOptions.filter(o => o.dataset.cat === chosen).forEach(o => svcSelect.appendChild(o.cloneNode(true)));
});

// Restore on page load if old value
(function() {
    const oldCat = "{{ old('service_category') }}";
    if (oldCat) { catSelect.value = oldCat; catSelect.dispatchEvent(new Event('change')); }
})();
</script>
@endsection
