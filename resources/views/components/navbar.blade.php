<header
  class="sticky top-0 z-50 w-full border-b border-solid border-primary/20 bg-background-light/80 backdrop-blur-lg dark:border-primary/30 dark:bg-background-dark/80">
  <div class="mx-auto flex max-w-[960px] items-center justify-between whitespace-nowrap px-4 py-3">

    <!-- Logo -->
    <div class="flex items-center gap-4 text-text-light-primary dark:text-text-dark-primary">
      <div class="size-6 text-primary">
        <!-- SVG -->
      </div>
      <h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">MascheNSoul</h2>
    </div>

    <!-- Navigation -->
    <div class="hidden items-center gap-9 md:flex">

      <!-- Always Visible (Guest + Auth Both) -->
      <a href="{{ url('/') }}" class="text-sm font-medium hover:text-primary
         {{ request()->is('/') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
        Home
      </a>

      <a href="{{ url('/contact') }}" class="text-sm font-medium hover:text-primary
         {{ request()->is('contact') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
        Contact
      </a>

      @guest
        <!-- Visible Only When Not Logged In -->
        <a href="{{ url('/services') }}" class="text-sm font-medium hover:text-primary
             {{ request()->is('services') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
          Services
        </a>

        <a href="{{ url('/about') }}" class="text-sm font-medium hover:text-primary
             {{ request()->is('about') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
          About Us
        </a>
      @endguest

      @auth
        @if(auth()->user()->id == 3 && auth()->user()->email == 'maschensoul.credadmin@gmail.com')
          <a href="{{ url('/dashboard') }}" class="text-sm font-medium hover:text-primary
               {{ request()->is('dashboard') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
            Dashboard
          </a>
        @endif

        <a href="{{ url('/shop') }}" class="text-sm font-medium hover:text-primary
         {{ request()->is('shop') ? 'text-primary' : 'text-text-light-primary dark:text-text-dark-primary' }}">
          Shop
        </a>
      @endauth



    </div>

    <!-- Right Side Buttons -->
    <div class="hidden md:flex gap-3">

      @guest
        <a href="{{ url('/login') }}"
          class="min-w-[84px] flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold hover:scale-105 transition-transform">
          Login
        </a>

        <a href="{{ url('/register') }}"
          class="min-w-[84px] flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold hover:scale-105 transition-transform">
          Register
        </a>
      @endguest

      @auth
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button
            class="min-w-[84px] flex items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold hover:scale-105 transition-transform">
            Logout
          </button>
        </form>
      @endauth

    </div>

  </div>
</header>