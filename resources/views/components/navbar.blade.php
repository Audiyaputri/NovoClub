<nav class="bg-white shadow-sm">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="flex h-16 items-center justify-between">

            <!-- LOGO -->
            <div class="flex items-center">

                <a href="{{ ('/home') }}">

                    <img
                        src="/img/NOVO.png"
                        alt="NovoClub"
                        class="h-10 w-auto"
                    >

                </a>

            </div>

            <!-- MENU DESKTOP -->
            <div class="hidden lg:flex lg:gap-x-8">

                <x-nav-link
                    href="{{ ('/home ')}}"
                    :active="request()->is('home')"
                >
                    Home
                </x-nav-link>

                <x-nav-link
                    href="{{ ('/about') }}"
                    :active="request()->is('about')"
                >
                    About
                </x-nav-link>

                <x-nav-link
                    href="{{ ('/activity') }}"
                    :active="request()->is('activity')"
                >
                    Activity
                </x-nav-link>

            </div>

            <!-- MENU MOBILE -->
            <div class="flex gap-x-4 lg:hidden text-sm">

                <x-nav-link
                    href="{{ ('/home') }}"
                    :active="request()->is('home')"
                >
                    Home
                </x-nav-link>

                <x-nav-link
                    href="{{ ('/about') }}"
                    :active="request()->is('about')"
                >
                    About
                </x-nav-link>

                <x-nav-link
                    href="{{ ('/activity') }}"
                    :active="request()->is('activity')"
                >
                    Activity
                </x-nav-link>

            </div>

        </div>

    </div>

</nav>