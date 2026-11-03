<nav class="bg-white border-b border-pink-100 shadow-sm">

    <div class="max-w-7xl mx-auto px-6">


        <div class="flex justify-between items-center h-20">

            <!-- LOGO -->
            <a href="{{ route('client.dashboard') }}" class="flex items-center gap-3">

                <img src="{{ asset('images/AliCan.png') }}" alt="AliCan" class="h-12 w-auto">

                <div class="hidden sm:block">

                    <span class="block text-xl font-bold text-gray-800">
                        AliCan
                    </span>

                    <span class="block text-xs text-gray-400">
                        Peluquería Canina
                    </span>

                </div>

            </a>


            <!-- MENU -->
            <div class="flex items-center gap-6">

                <a href="{{ route('client.dashboard') }}"
                    class="text-sm font-medium text-gray-600 hover:text-pink-500 transition">

                    Inicio

                </a>

                <a href="{{ route('client.pets.index') }}"
                    class="text-sm font-medium text-gray-600 hover:text-pink-500 transition">
                    Mis mascotas
                </a>

                <a href="{{ route('client.appointments.index') }}"
                    class="text-sm font-medium text-gray-600 hover:text-pink-500 transition">
                    Mis citas
                </a>

                <a href="{{ route('client.appointments.create') }}"
                    class="text-sm font-medium text-gray-600 hover:text-pink-500 transition">
                    Reservar
                </a>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::guard('client')->user()?->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('client.profile.edit')">
                                {{ __('Perfil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('client.logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('client.logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    {{ __('Cerrar sesión') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>

            </div>


        </div>

</nav>
