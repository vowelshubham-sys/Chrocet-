<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>MascheNSoul Contact Page</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <script id="tailwind-config">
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

<body class="font-display">
  <div
    class="relative flex h-auto min-h-screen w-full flex-col bg-background-light dark:bg-background-dark group/design-root overflow-x-hidden">
    <x-navbar />
    <div class="layout-container flex h-full grow flex-col">
      <div class="flex flex-1 justify-center py-5">
        <div class="layout-content-container flex flex-col max-w-[1100px] flex-1">

          <main class="flex-1 px-4 py-8 md:px-8 md:py-16">
            <div class="flex flex-wrap justify-between gap-4 p-4 mb-12">
              <div class="flex min-w-72 flex-col gap-3 max-w-2xl mx-auto text-center">
                <p
                  class="text-slate-900 dark:text-white text-4xl md:text-5xl font-black leading-tight tracking-[-0.033em]">
                  Get in Touch</p>
                <p class="text-slate-600 dark:text-slate-400 text-base font-normal leading-normal">We'd love to hear
                  from you! Reach out for custom orders, questions, or just to say hello.</p>
              </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
              <div
                class="lg:col-span-3 bg-white dark:bg-background-dark/50 p-6 sm:p-8 rounded-xl border border-primary/20 dark:border-primary/10">
                <h2
                  class="text-slate-900 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-0 pb-6 pt-0">
                  Send us a Message</h2>
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                  @csrf
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <label class="flex flex-col">
                      <p class="text-slate-800 dark:text-slate-200 text-sm font-medium leading-normal pb-2">Name</p>
                      <input
                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-primary/20 dark:border-primary/20 bg-background-light dark:bg-background-dark h-12 placeholder:text-slate-400 dark:placeholder:text-slate-500 p-[15px] text-base font-normal leading-normal"
                        placeholder="Enter your name" name="name" id="name" value="" />
                    </label>
                    <label class="flex flex-col">
                      <p class="text-slate-800 dark:text-slate-200 text-sm font-medium leading-normal pb-2">Email</p>
                      <input
                        class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-primary/20 dark:border-primary/20 bg-background-light dark:bg-background-dark h-12 placeholder:text-slate-400 dark:placeholder:text-slate-500 p-[15px] text-base font-normal leading-normal"
                        placeholder="Enter your email address" name="email" id="email" value="" />
                    </label>
                  </div>
                  <label class="flex flex-col">
                    <p class="text-slate-800 dark:text-slate-200 text-sm font-medium leading-normal pb-2">Your Message
                    </p>
                    <textarea
                      class="form-textarea flex w-full min-w-0 flex-1 resize-y overflow-hidden rounded-lg text-slate-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-primary/20 dark:border-primary/20 bg-background-light dark:bg-background-dark min-h-32 placeholder:text-slate-400 dark:placeholder:text-slate-500 p-[15px] text-base font-normal leading-normal"
                      placeholder="Tell us about your project or inquiry..." name="message" id="message"></textarea>
                  </label>
                  <div>
                    <button
                      class="flex w-full sm:w-auto min-w-[120px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-6 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em]">
                      <span class="truncate">Send Message</span>
                    </button>
                  </div>
                </form>
              </div>
              <div class="lg:col-span-2 space-y-8">
                <div class="space-y-4">
                  <h3 class="text-slate-800 dark:text-slate-100 text-lg font-bold">Or Reach Us Directly</h3>
                  <div class="space-y-3">
                    <a class="flex items-center gap-4 p-4 rounded-lg bg-white dark:bg-background-dark/50 border border-primary/20 dark:border-primary/10 hover:bg-primary/5 dark:hover:bg-primary/10 transition-colors"
                      href="#">
                      <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">call</span>
                      </div>
                      <div>
                        <p class="text-slate-800 dark:text-slate-200 font-semibold">Order on WhatsApp</p>
                        <p class="text-slate-600 dark:text-slate-400 text-sm">Tap to chat</p>
                      </div>
                    </a>
                    <a class="flex items-center gap-4 p-4 rounded-lg bg-white dark:bg-background-dark/50 border border-primary/20 dark:border-primary/10 hover:bg-primary/5 dark:hover:bg-primary/10 transition-colors"
                      href="#">
                      <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">photo_camera</span>
                      </div>
                      <div>
                        <p class="text-slate-800 dark:text-slate-200 font-semibold">Message on Instagram</p>
                        <p class="text-slate-600 dark:text-slate-400 text-sm">@maschensoul</p>
                      </div>
                    </a>
                    <a class="flex items-center gap-4 p-4 rounded-lg bg-white dark:bg-background-dark/50 border border-primary/20 dark:border-primary/10 hover:bg-primary/5 dark:hover:bg-primary/10 transition-colors"
                      href="mailto:hello@maschensoul.com">
                      <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-xl">mail</span>
                      </div>
                      <div>
                        <p class="text-slate-800 dark:text-slate-200 font-semibold">Email Us</p>
                        <p class="text-slate-600 dark:text-slate-400 text-sm">hello@maschensoul.com</p>
                      </div>
                    </a>
                  </div>
                </div>
                <div class="space-y-4">
                  <h3 class="text-slate-800 dark:text-slate-100 text-lg font-bold">Find Us</h3>
                  <div class="aspect-video w-full rounded-xl overflow-hidden bg-primary/10">
                    <div class="w-full h-full bg-cover bg-center"
                      data-alt="A placeholder map showing a city location with desaturated colors."
                      data-location="Los Angeles"
                      style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA0kmZrt1FWxEnfKLmd9yD_KlmuUljPQPpt4irr_n-rqMI9DOBZgXJf6DOFh8FdgJ7SzPWYu_go0rN5bz0woXX50faTuJqhOpV104PgL1J8P81a5fTXRBq42_N40JDQFLuWoe3bwz5_a5EDSg1E_6ERklUNYskxbWZju9XXWRGsjBzb4B7frtkeNb2YRkNEhzsux61b3byBN9DF0NZjo5VPBP5R9kQFF6uwWorjddhnZeXvojjchDUAZ_tcHxavHceo0nv8anPaqz2e')">
                    </div>
                  </div>
                  <div class="flex items-start gap-4 pt-2">
                    <span class="material-symbols-outlined text-xl text-primary mt-1">location_on</span>
                    <div>
                      <p class="text-slate-800 dark:text-slate-200 font-semibold">Our Studio</p>
                      <p class="text-slate-600 dark:text-slate-400 text-sm">123 Yarn Street, Craftville, CA 90210</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </main>
        </div>
      </div>
    </div>
  </div>
</body>

</html>