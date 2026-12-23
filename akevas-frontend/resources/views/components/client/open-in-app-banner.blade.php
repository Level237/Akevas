@props([
    'path' => '',
    'label' => 'Ouvrir dans l\'application Akevas',
])

@php
    $scheme = trim((string) config('akevas.mobile.scheme', 'akevas'));
    $androidPackage = trim((string) config('akevas.mobile.android_package', 'com.level.akevas'));
    $playStoreUrl = trim((string) config('akevas.mobile.play_store_url', ''));
    $appStoreUrl = trim((string) config('akevas.mobile.app_store_url', ''));
    $cleanPath = ltrim((string) $path, '/');
    $deepLink = $cleanPath !== '' ? "{$scheme}://{$cleanPath}" : "{$scheme}://";
    $fallbackUrl = $playStoreUrl !== '' ? $playStoreUrl : url()->current();
    $androidIntentUrl = "intent://{$cleanPath}#Intent;scheme={$scheme};package={$androidPackage};S.browser_fallback_url=" . rawurlencode($fallbackUrl) . ';end';
@endphp

<div
    x-data="{
        open: false,
        deepLink: @js($deepLink),
        androidIntentUrl: @js($androidIntentUrl),
        appStoreUrl: @js($appStoreUrl),
        init() {
            try {
                if (sessionStorage.getItem('akevas_app_modal_dismissed') === '1') {
                    return;
                }
            } catch (e) {}

            if (window.matchMedia('(max-width: 767px)').matches) {
                setTimeout(() => {
                    this.open = true;
                }, 350);
            }
        },
        dismiss() {
            this.open = false;
            try {
                sessionStorage.setItem('akevas_app_modal_dismissed', '1');
            } catch (e) {}
        },
        openInApp(event) {
            const ua = navigator.userAgent || '';
            const isAndroid = /Android/i.test(ua);
            const isIOS = /iPhone|iPad|iPod/i.test(ua);

            if (isAndroid) {
                event.preventDefault();
                window.location.href = this.androidIntentUrl;
                return;
            }

            if (isIOS && this.appStoreUrl) {
                const start = Date.now();
                setTimeout(() => {
                    if (!document.hidden && Date.now() - start < 2000) {
                        window.location.href = this.appStoreUrl;
                    }
                }, 1400);
            }
        }
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    @keydown.escape.window="if (open) dismiss()"
    class="md:hidden"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-cloak
        x-transition.opacity.duration.200ms
        @click="dismiss()"
        class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px]"
        aria-hidden="true"
    ></div>

    {{-- Bottom Sheet Modal (style Facebook mobile web) --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        role="dialog"
        aria-modal="true"
        aria-label="Ouvrir dans l'application Akevas"
        class="fixed inset-x-0 bottom-0 z-50 rounded-t-3xl bg-white px-5 pb-[calc(1.5rem+env(safe-area-inset-bottom))] pt-3 shadow-2xl"
    >
        {{-- Drag handle --}}
        <div class="mx-auto mb-4 h-1 w-10 rounded-full bg-slate-200"></div>

        {{-- Header --}}
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-slate-100 bg-slate-50 p-1.5">
                    <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-full w-full object-contain">
                </div>
                <div>
                    <p class="text-base font-bold text-slate-900">Akevas Mobile</p>
                    <p class="text-xs text-slate-500">Meilleure expérience dans l'application</p>
                </div>
            </div>
            <button
                type="button"
                @click="dismiss()"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Fermer"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <p class="mt-4 text-sm leading-relaxed text-slate-600">
            {{ $label }} pour profiter d'une navigation plus rapide, du suivi de commande et des notifications en temps réel.
        </p>

        {{-- Actions --}}
        <div class="mt-5 space-y-2.5">
            <a
                href="{{ $deepLink }}"
                @click="openInApp($event)"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#ed7e0f] px-4 py-3.5 text-sm font-semibold text-white transition hover:bg-[#d97009]"
            >
                <span>Ouvrir dans l'application</span>
            </a>

            <button
                type="button"
                @click="dismiss()"
                class="flex w-full cursor-pointer items-center justify-center rounded-xl bg-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-200/80"
            >
                Continuer sur le navigateur
            </button>
        </div>
    </div>
</div>
