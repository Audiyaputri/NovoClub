<x-layout>
    <x-slot:judul>
        {{ $title }}
    </x-slot:judul>
    <section
        class="relative isolate overflow-hidden bg-white px-6 py-24 lg:px-8">
        <div
            aria-hidden="true"
            class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80">
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 rotate-30 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72rem]">
            </div>
        </div>
        <div
            aria-hidden="true"
            class="absolute inset-x-0 top-[calc(100%-13rem)] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[calc(100%-30rem)]">
            <div
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"
                class="relative left-[calc(50%+3rem)] aspect-[1155/678] w-[36rem] -translate-x-1/2 bg-gradient-to-tr from-pink-300 to-indigo-400 opacity-30 sm:left-[calc(50%+36rem)] sm:w-[72rem]">
            </div>
        </div>
        <div class="relative z-10 mx-auto max-w-7xl">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-5xl font-black text-gray-900 md:text-6xl">
                    Novo Club
                    <span
                        class="bg-gradient-to-r from-pink-400 to-indigo-500 bg-clip-text text-transparent">
                        Activities
                    </span>
                </h2>
                <p class="mt-6 text-lg text-gray-500">
                    Berbagai kegiatan NovoClub yang berfokus pada pengembangan
                    kreativitas, teknologi, kolaborasi, dan inovasi mahasiswa
                    melalui seminar, workshop, community gathering, serta event
                    inspiratif lainnya.
                </p>
            </div>
            <div class="mt-20 grid gap-10 lg:grid-cols-3">
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/ojkMlg2.jpeg') }}"
                            alt="Seminar"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Apr 10, 2026</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Seminar 
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Novo Planning 'Emplowering Student to Design Their Future'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Seminar pengembangan diri mahasiswa untuk membantu
                            merancang masa depan melalui inovasi, kreativitas,
                            dan penguatan soft skill.
                        </p>
                    </div>
                </article>
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/nextstep2.JPG') }}"
                            alt="UpSkills"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Mar 10, 2026</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Up Skills
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Novo Next Step 'Start Now, Shape Your Tomorrow'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Program peningkatan kemampuan mahasiswa melalui
                            pelatihan, mentoring, dan motivasi untuk membangun
                            karier serta masa depan yang lebih baik.
                        </p>
                    </div>
                </article>
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/novosphere.jpeg') }}"
                            alt="Community"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Feb 15, 2026</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Community
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Novo Sphere 'Bonding Novo Club Wilayah Kediri'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Kegiatan bonding dan networking antar anggota
                            Novo Club wilayah Kediri guna mempererat relasi,
                            solidaritas, dan kolaborasi komunitas.
                        </p>
                    </div>
                </article>
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/welpartMlg.jpeg') }}"
                            alt="Seminar"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Apr 25, 2026</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Party 
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Welcoming Party Novo Club Batch 4 Malang 'Berani Berinovasi, Berdampak Tanpa Batas'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Acara penyambutan anggota baru Novo Club Batch 4
                            Malang dengan kegiatan inspiratif, hiburan,
                            dan penguatan semangat inovasi.
                        </p>
                    </div>
                </article>
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/swarnadwipa.jpeg') }}"
                            alt="Seminar"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Des 6, 2025</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Creative 
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Novo Fashion Show & Membatik 'Swarnadwipa Panjinastra'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Kegiatan creative event yang memadukan fashion show,
                            budaya membatik, dan kreativitas mahasiswa dalam
                            melestarikan budaya modern Indonesia.
                        </p>
                    </div>
                </article>
                <article
                    class="group overflow-hidden rounded-[32px] border border-gray-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">
                    <div class="relative h-64 overflow-hidden">
                        <img
                            src="{{ url('img/welpartSby.JPG') }}"
                            alt="Seminar"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"
                        ></div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <p>Apr 25, 2026</p>
                            <span
                                class="rounded-full border border-indigo-200 bg-indigo-100 px-3 py-1 text-indigo-600">
                                Party 
                            </span>
                        </div>
                        <h3
                            class="mt-5 text-2xl font-bold leading-tight text-gray-900 transition duration-300 group-hover:text-indigo-600">
                            Welcoming Party Novo Club Batch 4 Surabaya 'Berani Berinovasi, Berdampak Tanpa Batas'
                        </h3>
                        <p class="mt-5 leading-relaxed text-gray-500">
                            Welcoming party anggota Novo Club Batch 4 Surabaya
                            untuk membangun kebersamaan, kreativitas,
                            dan semangat berdampak tanpa batas.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</x-layout>