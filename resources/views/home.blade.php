<x-layout>
    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>
    <section class="relative isolate overflow-hidden min-h-screen px-6 py-24 lg:px-8">
        <div
            aria-hidden="true"
            class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80"
        >
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 rotate-30 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72rem]"
            >
            </div>
        </div>
        <div class="mx-auto w-full py-32 sm:py-48 lg:py-56">
            <div class="text-center">
                <h2 class="text-5xl font-black text-gray-900 md:text-6xl">
                    Welcome to
                    <span
                        class="bg-gradient-to-r from-pink-400 to-indigo-500 bg-clip-text text-transparent"
                    >
                        Novo Club
                    </span>
                </h2>
                <p class="mt-8 text-lg font-medium text-pretty text-gray-500 sm:text-xl/8">
                    NovoClub adalah komunitas mahasiswa yang berani
                    berinovasi, berkembang, dan memberikan dampak tanpa
                    batas melalui teknologi dan kreativitas.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a
                        href="{{ ('/about') }}"
                        class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-500"
                    >About Novo Club</a>
                    <a
                        href="{{ ('/activity') }}"
                        class="text-sm font-semibold text-gray-900"
                    >Journey →</a>
                </div>
            </div>
        </div>
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]"
        >
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%+3rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%+36rem)] sm:w-[72rem]"
            >
            </div>
        </div>
    </section>
</x-layout>