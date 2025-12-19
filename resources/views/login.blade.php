<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>MascheNSoul Login Page</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .material-symbols-outlined {
      font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
  </style>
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
            "display": ["Plus Jakarta Sans"]
          },
          borderRadius: { "DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px" },
        },
      },
    }
  </script>
</head>

<body>
  <div
    class="relative flex min-h-screen w-full flex-col items-center justify-center bg-background-light dark:bg-background-dark font-display"
    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCEWVkrAwFuWgs_IeHhF_jg9ujO0BoXquP_5iDVhQvNPszEnOMXrYDDwmjspHjAWb5UDBpHkkHE_EtNjYGqmIRXwl_82gM14Y5vHNEU6PpV9egAxZbK6wv9q1xx0nTAJ5zk9FN0BTAj00QWDmTNCxPmvBJC5wxyn8bn28Yr35uDLpRNxuIhbpsUzRGL0e-WIEv9pGPQZPobGY-m82DR496pm3LcD5plxp2LGMweh48yLgkCOm4bp4bLcsas-TiUlK6QLBa9ys_hkYrx"); background-repeat: repeat;'>
    <div class="relative w-full max-w-md p-6 sm:p-8">
      <div class="flex flex-col items-center gap-6 rounded-xl bg-[#FFF7F0] p-8 shadow-lg dark:bg-[#3e2c31]">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-4xl text-[#ee2b5b]"> all_inclusive </span>
          <h2 class="text-2xl font-bold text-[#4A4A4A] dark:text-white">MascheNSoul</h2>
        </div>
        <div class="w-full text-center">
          <h1 class="text-[#4A4A4A] dark:text-white tracking-light text-[32px] font-bold leading-tight">Welcome Back!
          </h1>
          <p class="mt-1 text-[#D4C5B7] dark:text-[#a89c91]">Log in to continue your crafty journey.</p>
        </div>
        <div class="w-full">
          <form class="flex flex-col gap-4" action="{{ route('login.check') }}" method="POST">
            @csrf
            <label class="flex w-full flex-col">
              <p class="pb-2 text-base font-medium leading-normal text-[#4A4A4A] dark:text-gray-200">Email</p>
              <input
                class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-[#D4C5B7] bg-white p-[15px] text-base font-normal leading-normal text-[#4A4A4A] placeholder:text-[#D4C5B7] focus:border-[#B8D4E3] focus:outline-0 focus:ring-2 focus:ring-[#B8D4E3]/50 dark:border-[#5a4a40] dark:bg-[#2c1d22] dark:text-white dark:placeholder:text-[#8d8076] dark:focus:border-[#8ab3c9]"
                placeholder="Enter your email address" name="email" id="loginEmail" type="email" value="" />
            </label>
            <label class="flex w-full flex-col">
              <p class="pb-2 text-base font-medium leading-normal text-[#4A4A4A] dark:text-gray-200">Password</p>
              <div class="flex w-full flex-1 items-stretch">
                <input
                  class="form-input flex h-14 w-full min-w-0 flex-1 resize-none overflow-hidden rounded-l-lg border border-r-0 border-[#D4C5B7] bg-white p-[15px] pr-2 text-base font-normal leading-normal text-[#4A4A4A] placeholder:text-[#D4C5B7] focus:border-[#B8D4E3] focus:outline-0 focus:ring-2 focus:ring-[#B8D4E3]/50 dark:border-[#5a4a40] dark:bg-[#2c1d22] dark:text-white dark:placeholder:text-[#8d8076] dark:focus:border-[#8ab3c9]"
                  placeholder="Enter your password" type="password" name="password" id="loginPassword" value="" />
                <div
                  class="flex items-center justify-center rounded-r-lg border border-l-0 border-[#D4C5B7] bg-white pr-[15px] text-[#D4C5B7] dark:border-[#5a4a40] dark:bg-[#2c1d22] dark:text-[#8d8076]">
                  <span class="material-symbols-outlined cursor-pointer">visibility</span>
                </div>
              </div>
            </label>
            <a class="text-right text-sm font-normal leading-normal text-[#B8D4E3] underline hover:text-[#9fc1d1]"
              href="#">Forgot password?</a>
            <button
              class="flex h-14 w-full items-center justify-center rounded-full bg-[#FADADD] py-2.5 text-base font-bold text-[#4A4A4A] transition-colors hover:bg-opacity-90 focus:outline-none focus:ring-2 focus:ring-[#FADADD]/50 focus:ring-offset-2 focus:ring-offset-[#FFF7F0] dark:focus:ring-offset-[#3e2c31]">Log
              In</button>
          </form>
        </div>
        <div class="w-full border-t border-[#D4C5B7] pt-4 text-center dark:border-[#5a4a40]">
          <p class="text-sm text-[#4A4A4A] dark:text-gray-300">
            Don't have an account?
            <a class="font-bold text-[#B8D4E3] underline hover:text-[#9fc1d1]" href="{{ url('/register') }}">Register</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</body>

</html>