@extends('modules.seller.auth.registration.layout')

@section('title', 'Identification nationale — Inscription Vendeur Akevas')
@section('progress', '33.4')

@section('step_content')
    <form
        method="POST"
        action="{{ route('seller.register.identity.store') }}"
        enctype="multipart/form-data"
        class="space-y-8"
        x-data="{
            submitting: false,
            compressingField: null,
            previewFront: null,
            previewBack: null,
            previewWithPerson: null,
            async setPreview(event, target, fieldName) {
                const input = event.target;
                if (!input.files || !input.files[0]) return;
                this.compressingField = fieldName;
                try {
                    if (window.akevasCompressInput) {
                        const result = await window.akevasCompressInput(input, {
                            maxWidth: 1600,
                            maxHeight: 1600,
                            quality: 0.8,
                            maxSizeMB: 1.0,
                            maxFiles: 1,
                        });
                        if (result.previews[0]) {
                            this[target] = result.previews[0];
                        }
                    } else {
                        this[target] = URL.createObjectURL(input.files[0]);
                    }
                } finally {
                    this.compressingField = null;
                }
            },
            clearFile(refName, target) {
                this[target] = null;
                if (this.$refs[refName]) this.$refs[refName].value = '';
            }
        }"
        @submit="submitting = true"
    >
        @csrf

        <div class="space-y-2">
            <h2 class="text-2xl font-semibold tracking-tight text-gray-900">Identification nationales</h2>
            <p class="text-sm text-gray-500">
                Identifiez vous en renseignant vos documents nationaux
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ([
                ['name' => 'identity_card_in_front', 'label' => 'Photo recto de la CNI ou passport', 'hint' => 'Cliquez pour ajouter le recto de la CNI', 'icon' => 'fa-regular fa-id-card', 'preview' => 'previewFront', 'ref' => 'cniFront'],
                ['name' => 'identity_card_in_back', 'label' => 'Photo verso de la CNI', 'hint' => 'Cliquez pour ajouter le verso de la CNI', 'icon' => 'fa-regular fa-address-card', 'preview' => 'previewBack', 'ref' => 'cniBack'],
                ['name' => 'identity_card_with_the_person', 'label' => 'Photo de vous avec votre CNI', 'hint' => 'Tenez votre CNI à côté de votre visage', 'icon' => 'fa-solid fa-user-check', 'preview' => 'previewWithPerson', 'ref' => 'cniPerson'],
            ] as $doc)
                @php $alreadyUploaded = !empty($identity[$doc['name']]); @endphp
                <div class="rounded-xl bg-white p-4 shadow-md transition-shadow duration-200 hover:shadow-lg">
                    <div class="space-y-3">
                        <label for="{{ $doc['name'] }}" class="block text-sm font-medium text-gray-700">
                            {{ $doc['label'] }} <span class="text-red-500">*</span>
                        </label>
                        <div class="group relative flex h-44 w-full flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 transition-colors hover:border-[#ed7e0f]">
                            <input
                                type="file"
                                id="{{ $doc['name'] }}"
                                name="{{ $doc['name'] }}"
                                x-ref="{{ $doc['ref'] }}"
                                accept="image/*"
                                class="hidden"
                                @if(!$alreadyUploaded) required @endif
                                @change="setPreview($event, @js($doc['preview']), @js($doc['name']))"
                            >

                            <div x-show="compressingField === @js($doc['name'])" x-cloak class="absolute inset-0 z-20 flex flex-col items-center justify-center gap-2 bg-white/90 text-xs font-medium text-[#ed7e0f]">
                                <span class="h-6 w-6 animate-spin rounded-full border-2 border-[#ed7e0f] border-t-transparent"></span>
                                <span>Compression...</span>
                            </div>

                            <template x-if="{{ $doc['preview'] }}">
                                <div class="relative h-full w-full">
                                    <img :src="{{ $doc['preview'] }}" alt="{{ $doc['label'] }}" class="h-full w-full object-cover">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition-opacity group-hover:opacity-100">
                                        <button
                                            type="button"
                                            @click.prevent="clearFile(@js($doc['ref']), @js($doc['preview']))"
                                            class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-xs font-medium text-white hover:bg-red-600"
                                        >
                                            <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                            <span>Supprimer</span>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <template x-if="!{{ $doc['preview'] }}">
                                <label for="{{ $doc['name'] }}" class="flex h-full w-full cursor-pointer flex-col items-center justify-center p-4 text-center">
                                    <i class="{{ $doc['icon'] }} mb-3 text-4xl text-[#ed7e0f] transition-transform group-hover:scale-110" aria-hidden="true"></i>
                                    @if($alreadyUploaded)
                                        <p class="text-sm font-medium text-emerald-700"><i class="fa-solid fa-circle-check mr-1"></i>Fichier enregistré</p>
                                        <p class="mt-1 text-xs text-gray-400">Cliquez pour remplacer</p>
                                    @else
                                        <p class="text-sm text-gray-500 group-hover:text-[#ed7e0f]">{{ $doc['hint'] }}</p>
                                        <p class="mt-1 text-xs text-gray-400">Format accepté : JPG, PNG</p>
                                    @endif
                                </label>
                            </template>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-between">
            <a
                href="{{ route('seller.register.personal') }}"
                class="rounded-lg bg-gray-400 px-6 py-3 text-sm font-medium text-white transition hover:bg-gray-500"
            >
                Précedent
            </a>

            <button
                type="submit"
                :disabled="submitting || compressingField !== null"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90 disabled:cursor-not-allowed disabled:opacity-50"
            >
                <span x-show="submitting" x-cloak class="h-4 w-4 animate-spin rounded-full border-2 border-white border-t-transparent"></span>
                <span x-text="submitting ? 'Validation...' : 'Suivant'">Suivant</span>
            </button>
        </div>
    </form>
@endsection
