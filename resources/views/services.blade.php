<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>MascheNSoul Services Page</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
    rel="stylesheet" />
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#ee2b5b",
            "background-light": "#f8f6f6",
            "background-dark": "#221015",
          },
          fontFamily: {
            "display": ["Plus Jakarta Sans", "Noto Sans", "sans-serif"]
          },
          borderRadius: { "DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px" },
        },
      },
    }
  </script>
  <style>
    .material-symbols-outlined {
      font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-[#5D5C61] dark:text-gray-300">
  <div class="relative flex min-h-screen w-full flex-col">
    <!-- TopNavBar -->
    <x-navbar />
    <main class="flex-grow">
      <div class="container mx-auto max-w-4xl px-4 py-12 sm:py-16 lg:py-24">
        <!-- PageHeading -->
        <div class="mb-12 text-center">
          <h1 class="text-4xl font-black tracking-tighter text-gray-900 dark:text-white sm:text-5xl lg:text-6xl">Our
            Custom Crochet Services</h1>
          <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-600 dark:text-gray-400">From lovable teddies to
            personalized gifts, we bring your creative ideas to life with our custom crochet creations. Let's make
            something special, just for you.</p>
        </div>
        <!-- TextGrid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">smart_toy</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Custom Teddies &amp; Dolls</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Unique, lovable characters and dolls handcrafted from
                your imagination.</p>
            </div>
          </div>
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">redeem</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Personalized Gifts</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Thoughtful, handmade gifts for birthdays, holidays,
                and special occasions.</p>
            </div>
          </div>
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">shopping_bag</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Handmade Crochet Bags</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Stylish and durable bags, totes, and purses made just
                for you.</p>
            </div>
          </div>
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">book_ribbon</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Hair Accessories</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Cute scrunchies, clips, and headbands to add a touch
                of handmade charm.</p>
            </div>
          </div>
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">key</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Keychains &amp; Charms</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Small, personalized accessories to adorn your keys,
                bags, or backpacks.</p>
            </div>
          </div>
          <div
            class="flex flex-col gap-3 rounded-xl border border-primary/10 bg-white p-6 transition-all hover:shadow-lg hover:shadow-primary/10 dark:border-primary/20 dark:bg-background-dark/50 dark:hover:shadow-primary/10">
            <div
              class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary dark:bg-primary/20">
              <span class="material-symbols-outlined text-2xl">cottage</span>
            </div>
            <div class="flex flex-col gap-1">
              <h2 class="text-lg font-bold text-gray-900 dark:text-white">Home Decor Items</h2>
              <p class="text-sm text-gray-600 dark:text-gray-400">Cozy decor like coasters, plant hangers, and small
                blankets to warm up your space.</p>
            </div>
          </div>
        </div>
        <!-- Process Section -->
        <div class="mt-16 sm:mt-24 lg:mt-32">
          <!-- SectionHeader -->
          <div class="mb-10 text-center">
            <h4 class="text-sm font-bold uppercase tracking-widest text-primary">How It Works</h4>
            <h3 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Your Custom Creation in 4
              Easy Steps</h3>
          </div>
          <!-- Timeline -->
          <div class="relative grid grid-cols-1 gap-x-8 gap-y-10 sm:grid-cols-[auto_1fr] sm:gap-y-12">
            <!-- Step 1 -->
            <div class="flex flex-col items-center">
              <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white">
                <span class="material-symbols-outlined text-2xl">chat_bubble</span>
              </div>
              <div class="mt-2 h-full w-0.5 bg-primary/20 dark:bg-primary/30"></div>
            </div>
            <div class="sm:pt-2">
              <p class="text-lg font-bold text-gray-900 dark:text-white">1. Consultation</p>
              <p class="mt-1 text-gray-600 dark:text-gray-400">Share your idea &amp; inspiration with us. Tell us what
                you're dreaming of, and we'll discuss the possibilities.</p>
            </div>
            <!-- Step 2 -->
            <div class="flex flex-col items-center">
              <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white">
                <span class="material-symbols-outlined text-2xl">draw</span>
              </div>
              <div class="mt-2 h-full w-0.5 bg-primary/20 dark:bg-primary/30"></div>
            </div>
            <div class="sm:pt-2">
              <p class="text-lg font-bold text-gray-900 dark:text-white">2. Design &amp; Quote</p>
              <p class="mt-1 text-gray-600 dark:text-gray-400">We'll craft a unique design plan and provide a detailed
                quote for your custom piece.</p>
            </div>
            <!-- Step 3 -->
            <div class="flex flex-col items-center">
              <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white">
                <span class="material-symbols-outlined text-2xl">laundry</span>
              </div>
              <div class="mt-2 h-full w-0.5 bg-primary/20 dark:bg-primary/30"></div>
            </div>
            <div class="sm:pt-2">
              <p class="text-lg font-bold text-gray-900 dark:text-white">3. Creation</p>
              <p class="mt-1 text-gray-600 dark:text-gray-400">Our skilled artisans will lovingly handcraft your item
                with attention to every stitch.</p>
            </div>
            <!-- Step 4 -->
            <div class="flex flex-col items-center">
              <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white">
                <span class="material-symbols-outlined text-2xl">local_shipping</span>
              </div>
            </div>
            <div class="sm:pt-2">
              <p class="text-lg font-bold text-gray-900 dark:text-white">4. Delivery</p>
              <p class="mt-1 text-gray-600 dark:text-gray-400">Your one-of-a-kind creation is carefully packaged and
                shipped directly to your door.</p>
            </div>
          </div>
        </div>
        <!-- CTA Section -->
        <div class="mt-16 rounded-xl bg-primary/10 p-8 text-center dark:bg-primary/20 sm:mt-24 lg:mt-32 sm:p-12">
          <h3 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">Ready to bring your
            idea to life?</h3>
          <p class="mx-auto mt-3 max-w-lg text-gray-600 dark:text-gray-300">Let's create something beautiful and unique
            together. Get in touch to start your custom order today.</p>
          <div class="mt-8">
            <button
              class="flex-none rounded-full bg-primary px-8 py-3 text-base font-bold text-white shadow-lg shadow-primary/30 transition hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              Start Your Custom Order
            </button>
          </div>
        </div>
      </div>
    </main>
    <x-footer />
  </div>
</body>

</html>