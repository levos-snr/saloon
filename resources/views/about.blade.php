@extends('layouts.app')

@section('title', 'About - Salon Management')

@section('content')
<section class="glass-panel-strong px-6 py-10 sm:px-10">
    <p class="subtle-label mb-3">About Salon Management</p>
    <h1 class="section-title">A premium operating core for modern salons</h1>
    <p class="mt-3 max-w-3xl text-base leading-relaxed text-slate-600">
        We combine refined client experiences with disciplined operations: bookings, services, inventory, billing, and role-based collaboration.
    </p>
</section>

<section class="mt-8 grid gap-5 md:grid-cols-2">
    <article class="glass-panel p-6">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-slate-900">Our Mission</h3>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">Enable every salon to run like a luxury brand: calm on the surface, efficient behind the scenes, and consistently excellent for every client.</p>
    </article>
    <article class="glass-panel p-6">
        <h3 class="font-['Cormorant_Garamond'] text-2xl font-semibold text-slate-900">What We Deliver</h3>
        <ul class="mt-3 space-y-2 text-sm text-slate-600">
            <li>- Precision appointment management</li>
            <li>- Structured staff workflows</li>
            <li>- Transparent service and product billing</li>
            <li>- Rich customer history and engagement</li>
        </ul>
    </article>
</section>

<section class="mt-8 glass-panel p-6 sm:p-8">
    <h3 class="font-['Cormorant_Garamond'] text-3xl font-semibold text-slate-900">Services & Brand Promise</h3>
    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'Hair artistry and treatment programs',
            'Nail and spa rituals',
            'Bridal and event experiences',
            'Personalized skincare journeys',
            'Premium beauty retail products',
            'Professional feedback and support loop',
        ] as $item)
            <div class="rounded-2xl border border-white/70 bg-white/70 px-4 py-3 text-sm text-slate-700">{{ $item }}</div>
        @endforeach
    </div>
</section>
@endsection
