<!-- Mobile Toggle Button -->
<button id="mobileMenuBtn"
    class="lg:hidden fixed top-4 left-4 z-[60] p-2 bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
    <span class="material-symbols-outlined text-gray-800 dark:text-gray-200">menu</span>
</button>

<!-- Sidebar Background Overlay (Mobile) -->
<div id="sidebarOverlay"
    class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[55] hidden lg:hidden"></div>

<!-- SideNavBar -->
<aside id="sidebar"
    class="fixed top-0 left-0 z-[70] h-screen w-64 flex flex-col border-r border-gray-200 bg-white dark:border-gray-800 dark:bg-background-dark 
           transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

    <div class="flex h-full flex-col justify-between p-4">
        <div class="flex flex-col gap-4">
            <!-- Logo -->
            <div class="flex gap-3 items-center px-3 py-2">
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCvwTGHHmDgfs7yz6lgFP1Msx794NXDPMeg4fiUQm6duZ2UlFm67-lMIuQiZckZSXpOK4-RxGk5Ha6j6xEH3oeDmM07ecvp3Bi-6-Am5ygJSgdzDuhXDiS72TyBDuoerxPS0hj9GjK49j_69o-fmaYGtkbSjckQXCmbmE3-N-I0PdLK1DWPSeCo00szQNnWcQgODVvWd1HKr_0tg9A63XfWszFTC2skwIirhAPhCoE-ML7AzbvS5tyCuKNFGFo8aF2Ryqufc7CLXOcq");'>
                </div>
                <div class="flex flex-col">
                    <h1 class="text-[#0e141b] dark:text-gray-100 text-base font-bold">MascheNSoul</h1>
                    <p class="text-[#4e7397] dark:text-gray-400 text-sm">Admin Panel</p>
                </div>
            </div>

            <!-- Menu -->
            <nav class="flex flex-col gap-2 mt-4">
                <a class="flex items-center gap-3 px-3 py-2 text-[#4e7397] dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg"
                    href="{{ url('/dashboard') }}">
                    <span class="material-symbols-outlined text-gray-800 dark:text-gray-200">dashboard</span>
                    <p class="text-sm font-medium">Dashboard</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary dark:bg-primary/20"
                    href="{{ url('/admin-add-product') }}">
                    <span class="material-symbols-outlined text-primary">inventory_2</span>
                    <p class="text-sm font-medium">Products</p>
                </a>
            </nav>
        </div>

        <!-- Logout -->
        <div class="flex flex-col gap-2">
            <a class="flex items-center gap-3 px-3 py-2 text-[#4e7397] dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg"
                href="#">
                <span class="material-symbols-outlined text-gray-800 dark:text-gray-200">logout</span>
                <p class="text-sm font-medium">Logout</p>
            </a>
        </div>
    </div>
</aside>

<!-- Mobile Toggle Script -->
<script>
    const btn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });
</script>
