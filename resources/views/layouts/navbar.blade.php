<nav class="fixed top-0 left-0 w-full bg-black text-white z-50 shadow-md">
    <div class="max-w-7xl mx-auto flex items-center justify-between px-4 sm:px-6 py-3">

        <a href="/home" class="flex items-center">
            <img src="{{ asset('images/logoPutih.png') }}" alt="Logo" class="h-12 sm:h-15 rounded-xl">
        </a>

        <ul class="hidden md:flex gap-5 font-bold list-none">
            <li><a href="/home" class="hover:text-blue-500 transition-colors">Home</a></li>
            <li><a href="/event" class="hover:text-blue-500 transition-colors">Event</a></li>
            <li><a href="/gallery" class="hover:text-blue-500 transition-colors">Galeri</a></li>
            <li><a href="/merch" class="hover:text-blue-500 transition-colors">Merchandise</a></li>
        </ul>

        <div class="md:hidden">
            <button id="menu-btn" class="focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" 
                     viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden bg-black text-white px-4 pt-2 pb-4 md:hidden">
        <ul class="flex flex-col gap-3 font-bold list-none">
            <li><a href="/home" class="hover:text-blue-500 transition-colors block">Home</a></li>
            <li><a href="/event" class="hover:text-blue-500 transition-colors block">Event</a></li>
            <li><a href="/gallery" class="hover:text-blue-500 transition-colors block">Galeri</a></li>
            <li><a href="/merch" class="hover:text-blue-500 transition-colors block">Merchandise</a></li>
        </ul>
    </div>
</nav>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>

<div class="h-20 md:h-20"></div>
