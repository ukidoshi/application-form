@extends('layouts.app')

@section('title', 'Подать заявку')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Подать заявку</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Услуга: <span class="font-medium text-slate-900">{{ $service->name }}</span>
        </p>
    </div>

    <form
        action="{{ route('applications.store') }}"
        method="POST"
        class="mx-auto max-w-xl space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
    >
        @csrf
        <input type="hidden" name="service_id" value="{{ $service->id }}">

        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Имя</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
            >
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
            >
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="message" class="mb-2 block text-sm font-medium text-slate-700">Сообщение</label>
            <textarea
                id="message"
                name="message"
                rows="5"
                required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200"
            >{{ old('message') }}</textarea>
            @error('message')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
            >
                Отправить
            </button>
            <a href="{{ route('applications.index') }}" class="text-center text-sm text-slate-600 hover:text-slate-900 sm:text-left">
                Отмена
            </a>
        </div>
    </form>
@endsection
