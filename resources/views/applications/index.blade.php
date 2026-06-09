@extends('layouts.app')

@section('title', 'Доступные услуги')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Услуги</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Выберите подходящую услугу и заполните форму
        </p>
    </div>

    @if ($services->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center sm:p-12">
            <p class="text-slate-600">Услуги отсутствуют</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($services as $service)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="font-semibold">{{ $service->name }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-700">
                        {{ $service->desc }}
                    </p>
                    <a
                        href="{{ route('applications.create', ['service_id' => $service->id]) }}"
                        class="mt-8 inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700 sm:w-auto"
                    >
                        Подать заявку
                    </a>
                </article>
            @endforeach
        </div>
    @endif
@endsection
