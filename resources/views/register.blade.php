<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>MascheNSoul Register Page</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
  </style>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#ee2b5b",
            "background-light": "#f8f6f6",
            "background-dark": "#221015",
            "brand-primary": "#EE8B8B",
            "brand-secondary": "#F8EAD8",
            "brand-text": "#5D4037",
            "brand-text-light": "#A1887F",
            "brand-border": "#D7CCC8",
            "brand-card-light": "#FFFFFF",
            "brand-card-dark": "#3E2723",
            "brand-text-dark": "#EFEBE9",
            "brand-border-dark": "#5D4037",
            "brand-text-light-dark": "#BCAAA4",
          },
          fontFamily: {
            "display": ["Plus Jakarta Sans", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.5rem",
            "lg": "1rem",
            "xl": "1.5rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>
</head>

<body class="font-display">
  <div %3e%3c="" 0="" 0h20l0="" 20m40="" 40="" 40\"="" 40l40="" 40v20l20=""
    class="relative flex min-h-screen w-full flex-col items-center justify-center bg-background-light dark:bg-background-dark p-4 group/design-root overflow-x-hidden"
    d='\"M0' fill='\"%23E0E0E0\"' fill-opacity='\"0.1\"' fill-rule='\"evenodd\"%3E%3Cpath' g%3e%3c="" height='\"40\"'
    style="background-image: url('data:image/svg+xml,%3Csvg width=\" svg%3e');"="" viewbox='\"0'
    xmlns='\"http://www.w3.org/2000/svg\"%3E%3Cg'>
    <div class="flex w-full max-w-md flex-col items-center space-y-6">
      <div class="flex flex-col items-center space-y-2 text-center">
        <svg class="text-brand-primary" fill="none" height="48" stroke="currentColor" stroke-linecap="round"
          stroke-linejoin="round" stroke-width="1.5" viewbox="0 0 24 24" width="48" xmlns="http://www.w3.org/2000/svg">
          <path
            d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22Z"
            fill="#F8EAD8"></path>
          <path
            d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18Z"
            stroke="#EE8B8B"></path>
          <path d="M12 2L12 6" stroke="#EE8B8B"></path>
          <path d="M12 18L12 22" stroke="#EE8B8B"></path>
          <path d="M22 12L18 12" stroke="#EE8B8B"></path>
          <path d="M6 12L2 12" stroke="#EE8B8B"></path>
        </svg>
        <h1 class="text-3xl font-bold tracking-tight text-brand-text dark:text-brand-text-dark">MascheNSoul</h1>
      </div>
      <div class="w-full rounded-xl bg-brand-card-light dark:bg-brand-card-dark p-8 shadow-lg">
        <div class="mb-6 flex flex-col items-center">
          <h1 class="text-brand-text dark:text-brand-text-dark text-2xl font-bold leading-tight">Create Your Account
          </h1>
          <p class="text-brand-text-light dark:text-brand-text-light-dark mt-1">Join our cozy community of creators!</p>
        </div>
        <form class="flex flex-col gap-4" action="{{ route('register.store') }}" method="POST">

        @csrf
          <label class="flex flex-col">
            <p class="text-brand-text dark:text-brand-text-dark text-sm font-medium leading-normal pb-2">Name</p>
            <input
              class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-brand-text dark:text-brand-text-dark focus:outline-none focus:ring-2 focus:ring-brand-primary/50 border border-brand-border dark:border-brand-border-dark bg-background-light dark:bg-background-dark h-12 placeholder:text-brand-text-light dark:placeholder:text-brand-text-light-dark px-4 text-base font-normal leading-normal"
              placeholder="Enter your name"  name="name" id="regName"  value="" />
          </label>
          <label class="flex flex-col">
            <p class="text-brand-text dark:text-brand-text-dark text-sm font-medium leading-normal pb-2">Email</p>
            <input
              class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-brand-text dark:text-brand-text-dark focus:outline-none focus:ring-2 focus:ring-brand-primary/50 border border-brand-border dark:border-brand-border-dark bg-background-light dark:bg-background-dark h-12 placeholder:text-brand-text-light dark:placeholder:text-brand-text-light-dark px-4 text-base font-normal leading-normal"
              placeholder="Enter your email address" name="email" id="regEmail" type="email" value="" />
          </label>
          <label class="flex flex-col">
            <p class="text-brand-text dark:text-brand-text-dark text-sm font-medium leading-normal pb-2">Password</p>
            <div class="relative flex w-full flex-1 items-stretch">
              <input
                class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-brand-text dark:text-brand-text-dark focus:outline-none focus:ring-2 focus:ring-brand-primary/50 border border-brand-border dark:border-brand-border-dark bg-background-light dark:bg-background-dark h-12 placeholder:text-brand-text-light dark:placeholder:text-brand-text-light-dark px-4 text-base font-normal leading-normal"
                placeholder="Create a password" name="password" id="regPassword" type="password" value="" />
              <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <span
                  class="material-symbols-outlined cursor-pointer text-brand-text-light dark:text-brand-text-light-dark">visibility</span>
              </div>
            </div>
          </label>
          <label class="flex flex-col">
            <p class="text-brand-text dark:text-brand-text-dark text-sm font-medium leading-normal pb-2">Confirm
              Password</p>
            <div class="relative flex w-full flex-1 items-stretch">
              <input
                class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-brand-text dark:text-brand-text-dark focus:outline-none focus:ring-2 focus:ring-brand-primary/50 border border-brand-border dark:border-brand-border-dark bg-background-light dark:bg-background-dark h-12 placeholder:text-brand-text-light dark:placeholder:text-brand-text-light-dark px-4 text-base font-normal leading-normal"
                placeholder="Confirm your password" name="password_confirmation" id="regConfirmPassword" type="password" value="" />
              <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                <span
                  class="material-symbols-outlined cursor-pointer text-brand-text-light dark:text-brand-text-light-dark">visibility_off</span>
              </div>
            </div>
          </label>
          <div class="flex items-center gap-2 pt-2">
            <input
              class="h-4 w-4 rounded border-brand-border dark:border-brand-border-dark text-brand-primary focus:ring-brand-primary/50 bg-background-light dark:bg-background-dark"
              id="terms-checkbox" type="checkbox" />
            <label class="text-sm text-brand-text-light dark:text-brand-text-light-dark" for="terms-checkbox">I agree to
              the <a class="font-medium text-brand-primary hover:underline" href="#">Terms &amp; Conditions</a></label>
          </div>
          <button
            class="flex h-12 w-full items-center justify-center rounded-lg bg-brand-primary px-6 text-base font-bold text-white shadow-sm transition-colors hover:bg-brand-primary/90 focus:outline-none focus:ring-2 focus:ring-brand-primary focus:ring-offset-2 dark:focus:ring-offset-brand-card-dark mt-4"
            type="submit">
            Register
          </button>
        </form>
      </div>
      <p class="text-center text-sm text-brand-text-light dark:text-brand-text-light-dark">Already have an account? <a
          class="font-medium text-brand-primary hover:underline" href="{{ url('/login') }}">Login</a></p>
    </div>
  </div>
</body>

</html>