@extends('layouts.admin')

@section('title', 'Clients — Administration Akevas')

@section('content')
    <div
        class="space-y-6"
        x-data="{
            query: '',
            customers: @js($customers),
            get filtered() {
                const q = this.query.trim().toLowerCase();
                if (!q) return this.customers;
                return this.customers.filter((c) =>
                    (c.userName || '').toLowerCase().includes(q)
                    || (c.email || '').toLowerCase().includes(q)
                    || (c.phone_number || '').toLowerCase().includes(q)
                );
            },
            formatDate(raw) {
                if (!raw) return 'N/A';
                const d = new Date(raw);
                return isNaN(d.getTime()) ? String(raw).slice(0, 10) : d.toLocaleDateString('fr-FR');
            }
        }"
    >
        <h1 class="text-2xl font-bold text-gray-900">Clients</h1>

        <div class="overflow-hidden rounded-xl bg-white shadow-md">
            <div class="border-b border-gray-100 p-4">
                <div class="relative max-w-md">
                    <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="text" x-model="query" placeholder="Rechercher un client..." class="w-full rounded-lg border border-gray-200 py-2 pl-9 pr-4 text-sm focus:border-[#ed7e0f] focus:outline-none">
                </div>
            </div>

            <div x-show="filtered.length === 0" class="py-12 text-center" @if (!empty($customers)) x-cloak @endif>
                <x-admin.icon name="users" class="mx-auto mb-3 h-12 w-12 text-gray-300" />
                <p class="text-sm text-gray-500">Aucun client trouvé</p>
            </div>

            <div x-show="filtered.length > 0" class="hidden overflow-x-auto lg:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-100 bg-gray-50/70 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-3.5">Nom</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Téléphone</th>
                            <th class="px-5 py-3.5">Quartier</th>
                            <th class="px-5 py-3.5">Date de création</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="customer in filtered" :key="customer.id">
                            <tr class="hover:bg-gray-50/60">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700" x-text="(customer.userName || 'C').charAt(0).toUpperCase()"></span>
                                        <span class="font-medium text-gray-900" x-text="customer.userName || 'Client'"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-gray-600" x-text="customer.email || ''"></td>
                                <td class="px-5 py-3.5 text-gray-600" x-text="customer.phone_number || ''"></td>
                                <td class="px-5 py-3.5 text-gray-600" x-text="customer.residence || 'N/A'"></td>
                                <td class="px-5 py-3.5 text-xs text-gray-500" x-text="formatDate(customer.created_at)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="filtered.length > 0" class="space-y-4 p-4 lg:hidden">
                <template x-for="customer in filtered" :key="'m-' + customer.id">
                    <div class="rounded-xl border border-gray-200 p-4 space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700" x-text="(customer.userName || 'C').charAt(0).toUpperCase()"></span>
                            <div>
                                <h3 class="font-semibold text-gray-900" x-text="customer.userName || 'Client'"></h3>
                                <p class="text-xs text-gray-500">Client</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-600" x-text="customer.email || ''"></p>
                        <p class="text-xs text-gray-600" x-text="customer.phone_number || ''"></p>
                        <p class="text-xs text-gray-500" x-text="'Inscrit le ' + formatDate(customer.created_at)"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
