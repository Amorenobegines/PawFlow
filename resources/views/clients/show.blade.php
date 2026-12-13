@extends('layouts.app')
@section('title', 'Ficha del cliente')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('clients.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">
            &larr; Volver a clientes
        </a>

        <div class="mt-5">
            <p class="text-sm font-semibold uppercase tracking-wider text-teal-600">AliCan · Administración</p>
            <h1 class="mt-1 text-3xl font-bold text-gray-800">Ficha de {{ $client->name }} {{ $client->last_name }}</h1>
            <p class="mt-2 text-gray-500">Datos del cliente, sus mascotas y el historial de citas.</p>
        </div>

        <section class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-gray-800">Datos del cliente</h2>
            <dl class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                    <dd class="mt-1 text-gray-900">{{ $client->name }} {{ $client->last_name }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Correo electrónico</dt>
                    <dd class="mt-1"><a href="mailto:{{ $client->email }}" class="text-teal-700 hover:underline">{{ $client->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Teléfono</dt>
                    <dd class="mt-1"><a href="tel:{{ $client->phone }}" class="text-teal-700 hover:underline">{{ $client->phone }}</a></dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <dt class="text-sm font-medium text-gray-500">Dirección</dt>
                    <dd class="mt-1 text-gray-900">{{ $client->address }}</dd>
                </div>
            </dl>
        </section>

        <section class="mt-6 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Mascotas</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $client->pets->count() }} mascotas</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                    <i class="fa-solid fa-paw text-lg"></i>
                </span>
            </div>

            @if ($client->pets->isEmpty())
                <p class="mt-5 rounded-xl bg-gray-50 px-4 py-6 text-center text-gray-500">Este cliente todavía no tiene mascotas registradas.</p>
            @else
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @foreach ($client->pets as $pet)
                        <article class="rounded-xl border border-pink-100 bg-pink-50/40 p-5">
                            <div class="flex items-center gap-4">
                                @if ($pet->photo)
                                    <img src="{{ asset('storage/' . $pet->photo) }}" alt="Foto de {{ $pet->name }}"
                                        class="h-20 w-20 rounded-xl object-cover">
                                @else
                                    <span class="flex h-20 w-20 items-center justify-center rounded-xl bg-pink-100 text-2xl text-pink-400">
                                        <i class="fa-solid fa-dog" aria-hidden="true"></i>
                                    </span>
                                @endif
                                <h3 class="text-lg font-semibold text-gray-800">{{ $pet->name }}</h3>
                            </div>
                            <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <dt class="text-gray-500">Raza</dt>
                                    <dd class="font-medium text-gray-800">{{ $pet->breed }}</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500">Edad</dt>
                                    <dd class="font-medium text-gray-800">{{ $pet->age }} años</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500">Peso</dt>
                                    <dd class="font-medium text-gray-800">{{ $pet->weight }} kg</dd>
                                </div>
                                <div>
                                    <dt class="text-gray-500">Sexo</dt>
                                    <dd class="font-medium text-gray-800">{{ $pet->gender_label }}</dd>
                                </div>
                            </dl>
                            <p class="mt-3 text-sm {{ $pet->allergic ? 'text-amber-700' : 'text-gray-500' }}">
                                {{ $pet->allergic ? 'Tiene alergias' : 'Sin alergias conocidas' }}
                            </p>
                            @if ($pet->observations)
                                <p class="mt-2 text-sm text-gray-600"><span class="font-medium">Observaciones:</span> {{ $pet->observations }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mt-6 mb-8 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Historial de citas</h2>
                    <p class="mt-1 text-sm text-gray-500">{{ $client->appointments->count() }} citas</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </span>
            </div>
            @if ($client->appointments->isEmpty())
                <p class="px-6 py-8 text-center text-gray-500">Este cliente todavía no tiene citas registradas.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-teal-500 text-white">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Fecha</th>
                                <th class="px-5 py-3 font-semibold">Hora</th>
                                <th class="px-5 py-3 font-semibold">Mascota</th>
                                <th class="px-5 py-3 font-semibold">Servicios</th>
                                <th class="px-5 py-3 font-semibold">Empleado/a</th>
                                <th class="px-5 py-3 font-semibold">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($client->appointments as $appointment)
                                @php
                                    $statusLabel = match ($appointment->status) {
                                        'completed' => 'Completada',
                                        'canceled' => 'Cancelada',
                                        default => 'Pendiente',
                                    };
                                    $statusClass = match ($appointment->status) {
                                        'completed' => 'bg-green-50 text-green-700',
                                        'canceled' => 'bg-red-50 text-red-700',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                @endphp
                                <tr class="hover:bg-teal-50/40">
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">{{ \Illuminate\Support\Carbon::parse($appointment->date)->format('d/m/Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-700">{{ substr((string) $appointment->time, 0, 5) }}</td>
                                    <td class="px-5 py-4 font-medium text-gray-800">{{ $appointment->pet?->name ?? 'Sin mascota' }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $appointment->services->pluck('name')->join(', ') ?: 'Sin servicios' }}</td>
                                    <td class="px-5 py-4 text-gray-600">{{ $appointment->user?->name ?? 'Sin asignar' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
