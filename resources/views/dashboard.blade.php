<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MascheNSoul Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                },
            },
        };
    </script>

    <style>
        body {
            font-family: "Inter", sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
        }

        .material-symbols-outlined.fill {
            font-variation-settings: "FILL" 1, "wght" 400, "GRAD" 0, "opsz" 24;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">

    <!-- Background Overlay (Mobile) -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <!-- Sidebar Component -->
    <x-sidebar />

    <div class="relative flex min-h-screen w-full">

        <!-- Main Content (Margin Removed on Mobile, Only Added on Desktop) -->
        <main class="flex-1 lg:ml-64 transition-all duration-300">

            <!-- Top Navbar -->
            <header
                class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-4 dark:border-slate-800 dark:bg-background-dark lg:px-8">
                
                <!-- LEFT: Mobile Menu Button + Title -->
                <div class="flex items-center gap-4">
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn"
                        class="lg:hidden flex items-center justify-center h-10 w-10 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800">
                        <span class="material-symbols-outlined text-gray-800 dark:text-gray-200">menu</span>
                    </button>

                    <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                        Dashboard Overview
                    </h2>
                </div>

                <!-- RIGHT SIDE: Search + Notifications + Profile -->
                <div class="flex items-center gap-4 flex-1 justify-end">
                    <label class="relative hidden sm:flex h-10 w-full max-w-xs items-center">
                        <span class="material-symbols-outlined absolute left-3 text-slate-500 dark:text-slate-400">search</span>
                        <input
                            class="form-input h-full w-full rounded-lg border-slate-200 bg-slate-50 pl-10 text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                            placeholder="Search..." type="search" />
                    </label>

                    <button
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        <span class="material-symbols-outlined text-xl">notifications</span>
                    </button>

                    <div class="bg-center bg-cover rounded-full size-10"
                        style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBGi6XUnHtwJqLJwV7mbB7b3h9inrTqfvH_GOw7G3j8hV6rgvfKv5nYEbrw2CPQFf2ZH5qkdwu0lryLVJaptn_PjSVhIABuIszmdS1V5iZn6SdFyynHTcOBKu_g79jmuY9YHH1jE9bJYIo9D9PRRnliEVHadION3OuFyko7av4CxkbtoEBFPqMbEVeYMxTUw5Av-K5kJENIKFeFRxYjf4S5Y_iXiTsG3rnbW4hTb4riz3B4r63HvnKM0t9aupwt7QAqVM86O0lC0mz7");'>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-4 md:p-8 flex flex-col gap-6">

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                    @foreach ([
                        ['Total Orders', '1,204', '+5.2%'],
                        ['Custom Requests', '86', '+12%'],
                        ['Total Products', '150', '+2.1%'],
                        ['Revenue', '$15,890', '+8.5%'],
                        ['Total Users', '750', '+1.8%']
                    ] as $stat)
                        <div class="flex flex-col gap-2 rounded-xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                            <p class="text-base font-medium text-slate-600 dark:text-slate-400">{{ $stat[0] }}</p>
                            <p class="text-3xl font-bold text-slate-900 dark:text-white">{{ $stat[1] }}</p>
                            <p class="text-base font-medium text-green-500">{{ $stat[2] }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Table -->
                <div class="flex flex-col gap-4">
                    <h2 class="text-[22px] font-bold text-slate-900 dark:text-white">
                        Recent Orders
                    </h2>

                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto">
                                <thead class="bg-slate-50 dark:bg-slate-800/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Order ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Total Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-medium text-slate-800 dark:text-slate-200">#8634</td>
                                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">Eleanor Pena</td>
                                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">Oct 12, 2023</td>
                                        <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-400">$112.50</td>
                                        <td class="px-6 py-4">
                                            <span class="bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded-full text-xs dark:bg-blue-900 dark:text-blue-300">
                                                Shipped
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <a href="#" class="text-primary">View Details</a>
                                        </td>
                                    </tr>

                                    <!-- Repeat others... -->

                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>


    <!-- Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById("sidebar");
        const btn = document.getElementById("mobileMenuBtn");
        const overlay = document.getElementById("sidebarOverlay");

        btn.addEventListener("click", () => {
            sidebar.classList.toggle("-translate-x-full");
            overlay.classList.toggle("hidden");
        });

        overlay.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });
    </script>

</body>

</html>
