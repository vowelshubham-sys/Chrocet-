<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>MascheNSoul Admin Add Product</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#197fe6",
                        "background-light": "#f6f7f8",
                        "background-dark": "#111921",
                    },
                    fontFamily: { display: ["Inter", "sans-serif"] },
                },
            },
        };
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400; }
        .material-symbols-outlined.fill { font-variation-settings: 'FILL' 1, 'wght' 400; }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <!-- SIDEBAR COMPONENT -->
    <x-sidebar />

    <!-- MAIN LAYOUT -->
    <div class="relative flex min-h-screen w-full">

        <!-- MAIN CONTENT -->
        <main class="flex-1 lg:ml-64 transition-all duration-300 p-4 sm:p-6 md:p-8">

            <div class="mx-auto max-w-4xl">

                <!-- PAGE HEADER -->
                <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

                    <!-- MOBILE MENU BUTTON -->
                    <button id="mobileMenuBtn"
                        class="lg:hidden flex items-center justify-center h-10 w-10 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800">
                        <span class="material-symbols-outlined text-gray-900 dark:text-gray-200">menu</span>
                    </button>

                    <p class="text-gray-900 dark:text-white text-3xl font-bold">Add New Product</p>

                    <div class="flex gap-2">
                        <a href="#product-list"
                           class="flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700">
                            Product List
                        </a>

                        <button form="productForm" type="submit"
                            class="flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-primary/90">
                            Publish Product
                        </button>
                    </div>
                </div>

                {{-- FLASH MESSAGES --}}
                @if(session('success'))
                    <div class="mb-4 p-3 text-green-800 bg-green-100 rounded">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-3 text-red-800 bg-red-100 rounded">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 p-3 text-red-800 bg-red-100 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM -->
                <form id="productForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- BASIC INFO -->
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                        <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">Basic Information</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Title -->
                            <div class="md:col-span-2">
                                <label class="flex flex-col">
                                    <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Product Title</p>
                                    <input name="title" value="{{ old('title') }}" required
                                        class="form-input h-12 px-4"
                                        placeholder="e.g., 'Amigurumi Bear in Blue Sweater'" />
                                </label>
                            </div>

                            <!-- Category -->
                            <div>
                                <label class="flex flex-col">
                                    <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Category</p>
                                    <select name="category" required
                                            class="form-select h-12 px-4">
                                        <option value="">Select Category</option>
                                        <option value="Teddy" {{ old('category')=='Teddy' ? 'selected':'' }}>Teddy</option>
                                        <option value="Doll" {{ old('category')=='Doll' ? 'selected':'' }}>Doll</option>
                                        <option value="Bag" {{ old('category')=='Bag' ? 'selected':'' }}>Bag</option>
                                        <option value="Hairpin" {{ old('category')=='Hairpin' ? 'selected':'' }}>Hairpin</option>
                                        <option value="Keychain" {{ old('category')=='Keychain' ? 'selected':'' }}>Keychain</option>
                                    </select>
                                </label>
                            </div>

                            <!-- Price -->
                            <div>
                                <label class="flex flex-col">
                                    <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Price</p>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-3 flex items-center text-gray-500">₹</span>

                                        <input name="price" value="{{ old('price') }}" required type="number" step="0.01" min="0"
                                            class="form-input h-12 pl-8 px-4"
                                            placeholder="25.00" />
                                    </div>
                                </label>
                            </div>

                        </div>
                    </div>

                    <!-- PRODUCT OPTIONS -->
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                        <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">Product Options</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Size Options -->
                            <div>
                                <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Size Options</p>

                                <div class="flex flex-wrap gap-2">
                                    <span class="size-tag">Small</span>
                                    <span class="size-tag">Medium</span>

                                    <input id="sizeInput" placeholder="Add size..."
                                           class="form-input min-w-[100px] bg-transparent border-none p-1 focus:ring-0 text-sm" />
                                </div>

                                <p class="text-xs text-gray-500 mt-2">Type a size and press enter to add it.</p>
                            </div>

                            <!-- Color Options -->
                            <div>
                                <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Color Options</p>

                                <div class="flex flex-wrap gap-2 items-center">
                                    <span class="color-tag">
                                        <span class="w-3 h-3 bg-pink-200 rounded-full"></span> Pink
                                    </span>
                                    <span class="color-tag">
                                        <span class="w-3 h-3 bg-blue-200 rounded-full"></span> Blue
                                    </span>

                                    <input id="colorInput" placeholder="Add color..."
                                           class="form-input min-w-[100px] bg-transparent border-none p-1 focus:ring-0 text-sm" />
                                </div>

                                <p class="text-xs text-gray-500 mt-2">Type a color and press enter.</p>
                            </div>

                        </div>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
                        <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">Description</h3>

                        <textarea name="description" rows="6"
                            class="form-textarea w-full p-4 text-sm"
                            placeholder="Describe your product...">{{ old('description') }}</textarea>
                    </div>

                    <!-- IMAGES + INVENTORY -->
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

                        <!-- IMAGES -->
                        <div class="lg:col-span-3 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">

                            <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">Product Images</h3>

                            <label for="dropzone-file"
                                class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 dark:border-gray-700 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700">

                                <span class="material-symbols-outlined text-gray-500 dark:text-gray-400 mb-2">upload_file</span>
                                <p class="text-gray-500 text-sm"><strong>Click to upload</strong> or drag and drop</p>
                                <p class="text-xs text-gray-500">Max 4 images</p>

                                <input id="dropzone-file" class="hidden" type="file" name="images[]" multiple accept="image/*"
                                       onchange="previewImages(event)" />
                            </label>

                            <div id="previewGrid" class="grid grid-cols-3 gap-4 mt-4"></div>

                        </div>

                        <!-- INVENTORY -->
                        <div class="lg:col-span-2 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">

                            <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">Inventory</h3>

                            <label class="flex flex-col">
                                <p class="text-gray-800 dark:text-gray-200 text-sm pb-2">Stock</p>
                                <input name="stock" type="number" value="{{ old('stock', 10) }}" min="0"
                                    class="form-input h-12 px-4"
                                    placeholder="Enter stock quantity" />
                            </label>

                        </div>
                    </div>

                </form>

                <!-- PRODUCT LIST -->
                <div id="product-list" class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6 mt-6">
                    <h3 class="text-gray-900 dark:text-white text-lg font-bold mb-4">All Products</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="table-head">Image</th>
                                    <th class="table-head">Title</th>
                                    <th class="table-head">Category</th>
                                    <th class="table-head">Price</th>
                                    <th class="table-head">Stock</th>
                                    <th class="table-head">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @forelse($products as $product)
                                <tr>
                                    <td class="table-data">
                                        @if($product->images->first())
                                            <img src="{{ asset('storage/'.$product->images->first()->image_path) }}"
                                                 class="w-16 h-16 object-cover rounded-lg" />
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-xs">No Img</div>
                                        @endif
                                    </td>

                                    <td class="table-data">{{ $product->title }}</td>
                                    <td class="table-data">{{ $product->category }}</td>
                                    <td class="table-data">₹{{ number_format($product->price, 2) }}</td>
                                    <td class="table-data">{{ $product->stock }}</td>
                                    <td class="table-data text-gray-500">—</td>
                                </tr>

                                @empty
                                <tr><td colspan="6" class="text-center py-6">No products yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </main>

    </div>


    <!-- SIDEBAR MOBILE SCRIPT -->
    <script>
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("sidebarOverlay");
        const btn = document.getElementById("mobileMenuBtn");

        btn?.addEventListener("click", () => {
            sidebar.classList.toggle("-translate-x-full");
            overlay.classList.toggle("hidden");
        });

        overlay?.addEventListener("click", () => {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        });
    </script>

    <!-- IMAGE PREVIEW SCRIPT -->
    <script>
        function previewImages(event) {
            const grid = document.getElementById("previewGrid");
            grid.innerHTML = "";

            const files = [...event.target.files].slice(0, 4);

            files.forEach(f => {
                const reader = new FileReader();
                reader.onload = e => {
                    grid.innerHTML += `
                        <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg" />
                    `;
                };
                reader.readAsDataURL(f);
            });
        }
    </script>

</body>
</html>
        