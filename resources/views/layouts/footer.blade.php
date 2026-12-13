<footer class="relative text-gray-700 overflow-hidden "
    style="background-image:
               radial-gradient(circle at 10px 10px, #a0eec6 2px, transparent 2px),
               radial-gradient(circle at 10px 10px, #fbcfe8 2px, transparent 2px);
               background-size: 50px 50px;">

    <!-- ================= DECORACIÓN SUPERIOR ================= -->

    <div class="absolute top-6 left-8 text-teal-200 text-3xl opacity-60">
        🐾
    </div>

    <div class="absolute top-16 right-16 text-teal-200 text-2xl opacity-50">
        🐾
    </div>

    <!-- ================= CONTENIDO ================= -->

    <div class="relative z-10 max-w-6xl mx-auto px-4 pt-8 pb-12">

        <div class="grid gap-12 items-start" style="grid-template-columns: repeat(4, minmax(0, 1fr));">

            <!-- ================= LOGO ================= -->
            <div class="text-left">
                <a href="/" class="inline-block">
                    <img src="/images/AliCan.png" alt="AliCan Peluquería Canina en Dos Hermanas"
                        class="h-16 w-auto mb-5">
                </a>

                <p class="text-sm leading-6 max-w-xs text-gray-600">
                    Peluquería canina en
                    <strong class="text-gray-800">Dos Hermanas (Sevilla)</strong>.
                </p>

                <p class="mt-4 text-sm leading-6 max-w-xs italic text-gray-500">
                    "Porque ellos también merecen sentirse guapos y cuidados."
                </p>

                <div class="flex items-center gap-2 mt-6">
                    <span class="w-8 h-[2px] bg-teal-300"></span>
                    <span class="text-teal-500 text-lg">🐾</span>
                    <span class="w-8 h-[2px] bg-teal-300"></span>
                </div>
            </div>

            <!-- ================= ENLACES ================= -->
            <div class="text-center">
                <h3 class="font-semibold text-lg text-gray-800 mb-6">Descubre AliCan</h3>

                <ul class="space-y-4 text-sm">
                    <li><a href="/" class="hover:text-teal-600 transition duration-200">Inicio</a></li>
                    <li><a href="#servicios" class="hover:text-teal-600 transition duration-200">Nuestros servicios</a>
                    </li>
                    <li><a href="{{ route('client.appointments.create') }}"
                            class="hover:text-teal-600 transition duration-200">Pedir
                            cita</a></li>
                    <li><a href="{{ route('contacts.index') }}"
                            class="hover:text-teal-600 transition duration-200">Contacto</a></li>
                </ul>

                <a href="{{ route('client.appointments.create') }}"
                    class="inline-flex items-center gap-2 mt-7 px-6 py-2.5 rounded-full
                           bg-teal-500 text-white text-sm font-medium hover:bg-teal-600
                           transition duration-200 shadow-sm">
                    🐾 Reservar cita
                </a>
            </div>

            <!-- ================= CONTACTO ================= -->
            <div class="text-left">
                <h3 class="font-semibold text-lg text-gray-800 mb-6">Estamos aquí para ti</h3>

                <div class="bg-white rounded-2xl p-5 shadow-sm border border-teal-100">
                    <div class="space-y-4 text-sm">

                        <div class="flex items-start gap-3">
                            <span class="text-lg">📍</span>
                            <div>
                                <p class="font-medium text-gray-800">Ubicación</p>
                                <a href="https://maps.google.com/?q=Dos+Hermanas+Sevilla" target="_blank"
                                    class="text-gray-500 hover:text-teal-600 transition">
                                    Dos Hermanas, Sevilla
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-lg">📞</span>
                            <div>
                                <p class="font-medium text-gray-800">Teléfono</p>
                                <a href="tel:+34612345678" class="text-gray-500 hover:text-teal-600 transition">
                                    612 345 678
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="text-lg">✉️</span>
                            <div>
                                <p class="font-medium text-gray-800">Email</p>
                                <a href="mailto:alican@gmail.com" class="text-gray-500 hover:text-teal-600 transition">
                                    alican@gmail.com
                                </a>
                            </div>
                        </div>

                        🐾
                    </div>
                </div>
            </div>

            <!-- ================= REDES ================= -->
            <div class="text-left">
                <h3 class="font-semibold text-lg text-gray-800 mb-6">Síguenos en redes</h3>

                <div class="rounded-2xl border border-teal-100 bg-gradient-to-br from-white to-teal-50 p-5 shadow-sm">
                    <p class="mb-4 text-sm leading-6 text-gray-600">Conoce nuestro día a día y habla con nosotros.</p>
                    <div class="flex items-center gap-3">
                        <a href="https://www.instagram.com/loimaginariodearya?xtok=c2RxcDA0ZTE4dDQ="
                            title="Instagram" aria-label="Síguenos en Instagram" target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-pink-100 text-pink-600 shadow-sm transition duration-200 hover:-translate-y-1 hover:bg-pink-500 hover:text-white hover:shadow-md">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                <circle cx="12" cy="12" r="4"></circle>
                                <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"></circle>
                            </svg>
                        </a>

                        <a href="https://www.facebook.com/profile.php?id=100046841806827" title="Facebook"
                            aria-label="Síguenos en Facebook" target="_blank" rel="noopener noreferrer"
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-600 shadow-sm transition duration-200 hover:-translate-y-1 hover:bg-blue-600 hover:text-white hover:shadow-md">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M13.5 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3V10H7.3v3h2.8v8h3.4Z">
                                </path>
                            </svg>
                        </a>

                        <a href="https://wa.me/34660314322" title="WhatsApp" aria-label="Escríbenos por WhatsApp"
                            target="_blank" rel="noopener noreferrer"
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600 shadow-sm transition duration-200 hover:-translate-y-1 hover:bg-green-500 hover:text-white hover:shadow-md">
                            <svg aria-hidden="true" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2a9.8 9.8 0 0 0-8.4 14.8L2.3 22l5.3-1.4A9.9 9.9 0 1 0 12 2Zm0 17.9a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 19.9Zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8.9-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.3.1-.5l.4-.4.2-.4c.1-.2 0-.3 0-.4s-.5-1.3-.7-1.8c-.2-.5-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 1.9s.8 2.2.9 2.3c.1.2 1.6 2.5 3.9 3.5.5.2.9.4 1.2.5.5.2 1 .2 1.3.1.4-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1 0-.1-.2-.2-.4-.3Z">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>

                🐾
            </div>

            <!-- ================= SEPARADOR ================= -->
            <div class="relative z-20 border-t border-teal-200">
                <div class="flex justify-between items-center text-xs text-gray-400">
                    <p>© {{ date('Y') }} AliCan</p>
                    <p>Peluquería Canina · Dos Hermanas (Sevilla)</p>
                </div>
            </div>

        </div>
    </div>

</footer>
