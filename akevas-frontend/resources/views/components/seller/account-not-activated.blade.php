@props([
    'storeState' => '0',
])

<div class="flex min-h-[calc(100vh-180px)] flex-col items-center justify-center py-8 sm:py-14">
    <div class="w-full max-w-2xl space-y-6 rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-xl sm:p-8">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-[#ed7e0f] sm:h-24 sm:w-24">
            <i class="fa-solid fa-shield-halved text-3xl sm:text-5xl" aria-hidden="true"></i>
        </div>

        <h2 class="text-lg font-bold text-gray-900 sm:text-2xl">Compte Vendeur Non Activé</h2>

        <p class="text-sm leading-relaxed text-gray-700 sm:text-base">
            Votre demande de création de compte vendeur est en cours de traitement. Notre équipe est en train de vérifier vos informations.
        </p>

        <p class="text-sm text-gray-600 sm:text-base">
            Vous recevrez une notification dès que votre compte sera activé. Cela peut prendre quelques heures.
        </p>

        <div class="mt-8 flex flex-col justify-center gap-4 sm:flex-row">
            <a
                href="{{ route('seller.help') }}"
                class="inline-flex items-center justify-center rounded-full border border-transparent bg-[#ed7e0f] px-6 py-3 text-sm font-medium text-white shadow-xs transition hover:bg-[#ed7e0f]/90 sm:text-base"
            >
                <i class="fa-regular fa-envelope mr-2" aria-hidden="true"></i>
                Contacter le support
            </a>

            <a
                href="{{ route('seller.account') }}"
                class="inline-flex items-center justify-center rounded-full border border-[#ed7e0f] bg-white px-6 py-3 text-sm font-medium text-[#ed7e0f] shadow-xs transition hover:bg-[#ed7e0f]/5 sm:text-base"
            >
                <i class="fa-solid fa-gear mr-2" aria-hidden="true"></i>
                Gérer mon profil
            </a>
        </div>

        @if ((string) $storeState === '2')
            <div class="pt-1">
                <a
                    href="{{ route('seller.docs.edit') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-rose-600 hover:underline"
                >
                    <i class="fa-regular fa-id-card text-xs" aria-hidden="true"></i>
                    Mettre à jour mes documents
                </a>
            </div>
        @endif

        <p class="pt-2 text-sm text-gray-500">Merci de votre patience.</p>
    </div>
</div>
