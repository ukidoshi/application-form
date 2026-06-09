@extends('layouts.app')

@section('title', 'Список заявок')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">Список заявок</h1>
        <p class="mt-2 text-sm text-slate-600 sm:text-base">
            Заявки сгруппированы по услугам
        </p>
    </div>

    @if ($services->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center sm:p-12">
            <p class="text-slate-600">Заявок пока нет</p>
            <a
                href="{{ route('applications.index') }}"
                class="mt-4 inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
            >
                Перейти к услугам
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($services as $service)
                <details
                    class="group rounded-xl border border-slate-200 bg-white shadow-sm"
                >
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 marker:content-none">
                        <div>
                            <h2 class="font-semibold">{{ $service->name }}</h2>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $service->applications->count() }} заявок
                            </p>
                        </div>
                        <span class="shrink-0 text-sm text-slate-500 transition group-open:rotate-180">▼</span>
                    </summary>

                    <div class="overflow-x-auto border-t border-slate-200">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600">
                                <tr>
                                    <th class="px-5 py-3 font-medium">Имя</th>
                                    <th class="px-5 py-3 font-medium">Email</th>
                                    <th class="px-5 py-3 font-medium">Сообщение</th>
                                    <th class="px-5 py-3 font-medium">Дата</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($service->applications as $application)
                                    <tr class="align-top">
                                        <td class="px-5 py-4 font-medium text-slate-900">
                                            {{ $application->name }}
                                        </td>
                                        <td class="px-5 py-4 text-slate-700">
                                            {{ $application->email }}
                                        </td>
                                        <td class="max-w-xs px-5 py-4 text-slate-700">
                                            {{ $application->message }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                            {{ $application->created_at->format('d.m.Y H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            @endforeach
        </div>
    @endif
@endsection
