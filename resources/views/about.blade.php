<x-layout>
    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>
    <section class="relative isolate overflow-hidden bg-white px-6 py-24 lg:px-8">
        <div
            aria-hidden="true"
            class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72rem]"
            ></div>
        </div>
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl">
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%+3rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%+36rem)] sm:w-[72rem]"
            ></div>
        </div>
        <div class="mx-auto max-w-7xl">
            <div class="grid items-center gap-16 lg:grid-cols-2">
                <div>
                    <span class="rounded-full bg-indigo-100 px-4 py-2 text-sm font-semibold text-indigo-600">
                        About Novo Club
                    </span>
                    <h1 class="mt-8 text-5xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                        Building Creative &
                        Innovative Student Communities
                    </h1>
                    <p class="mt-8 text-lg leading-8 text-gray-600">
                        NovoClub adalah komunitas mahasiswa yang fokus
                        pada pengembangan diri, kreativitas, inovasi,
                        dan kolaborasi digital modern.
                    </p>
                    <div class="mt-10 grid gap-6 sm:grid-cols-2">
                        <div class="rounded-2xl border border-gray-200 bg-white/70 p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Community
                            </h3>
                            <p class="mt-2 text-gray-600">
                                {{ $community }}
                            </p>
                        </div>
                        <div class="rounded-2xl border border-gray-200 bg-white/70 p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Tagline
                            </h3>
                            <p class="mt-2 text-gray-600">
                                {{ $tagline }}
                            </p>
                        </div>
                        <div class="rounded-2xl border border-gray-200 bg-white/70 p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Focus
                            </h3>
                            <p class="mt-2 text-gray-600">
                                {{ $focus }}
                            </p>
                        </div>
                        <div class="rounded-2xl border border-gray-200 bg-white/70 p-6 shadow-sm">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Vision
                            </h3>
                            <p class="mt-2 text-gray-600">
                                {{ $vision }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 rounded-2xl border border-gray-200 bg-white/70 p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Mission
                        </h3>
                        <p class="mt-2 leading-relaxed text-gray-600">
                            {{ $mission }}
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-5">
                    <div class="space-y-5">
                        <img
                            src="{{ url('img/best.jpeg') }}"
                            alt="Learning"
                            class="h-72 w-full rounded-3xl object-cover shadow-xl">
                        <img
                            src="{{ url('img/aku.jpeg') }}"
                            alt="Workspace"
                            class="h-56 w-full rounded-3xl object-cover shadow-xl">
                    </div>
                    <div class="space-y-5 pt-12">
                        <img
                            src="{{ url('img/ftKania.jpeg') }}"
                            alt="Discussion"
                            class="h-56 w-full rounded-3xl object-cover shadow-xl">
                        <img
                            src="{{ url('img/mc.jpeg') }}"
                            alt="Office"
                            class="h-72 w-full rounded-3xl object-cover shadow-xl">
                    </div>
                </div>
            </div>
<div class="mt-32">
    <div class="text-center">
        <h2 class="text-4xl font-bold text-gray-900 sm:text-5xl">
            Novo Club Values
        </h2>
        <p class="mt-6 text-lg leading-8 text-gray-600">
            Nilai yang diterapkan dalam komunitas Novo Club
            untuk membangun mahasiswa yang kreatif,
            inovatif, berkembang, dan berdampak tanpa batas.
        </p>
    </div>
    <div class="mt-16 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Innovation
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Novo Club mendorong mahasiswa untuk berani
                menciptakan ide baru dan solusi kreatif
                dalam bidang teknologi maupun organisasi.
            </p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Collaboration
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Membangun kerja sama yang solid antar anggota
                untuk menciptakan lingkungan komunitas
                yang suportif dan inspiratif.
            </p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Self Development
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Novo Club menjadi wadah pengembangan diri
                mahasiswa melalui seminar, workshop,
                dan berbagai kegiatan edukatif.
            </p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Leadership
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Membentuk jiwa kepemimpinan mahasiswa
                agar mampu berani mengambil keputusan
                dan memberikan dampak positif.
            </p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Creativity
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Mengembangkan kreativitas anggota melalui
                kegiatan digital, desain, branding,
                dan project komunitas modern.
            </p>
        </div>
        <div class="rounded-3xl border border-gray-200 bg-white/70 p-8 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
            <h3 class="text-2xl font-semibold text-gray-900">
                Positive Impact
            </h3>
            <p class="mt-4 leading-relaxed text-gray-600">
                Novo Club hadir untuk memberikan dampak
                positif bagi mahasiswa, lingkungan,
                dan perkembangan komunitas digital.
            </p>
        </div>
    </div>
</div></div></section>
</x-layout>