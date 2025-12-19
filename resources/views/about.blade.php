<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>MascheNSoul About Us</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#ee2b5b",
            "background-light": "#fcf8f9",
            "background-dark": "#221015",
            "surface-light": "#ffffff",
            "surface-dark": "#2a161b",
            "text-light-primary": "#1b0d11",
            "text-dark-primary": "#fcf8f9",
            "text-light-secondary": "#9a4c5f",
            "text-dark-secondary": "#e7beca",
          },
          fontFamily: {
            display: ["Plus Jakarta Sans", "Noto Sans", "sans-serif"],
          },
          borderRadius: {
            DEFAULT: "0.75rem",
            lg: "1rem",
            xl: "1.5rem",
            full: "9999px",
          },
        },
      },
    };
  </script>
  <style>
    body {
      font-family: "Plus Jakarta Sans", "Noto Sans", sans-serif;
    }
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display">
  <div class="relative flex min-h-screen w-full flex-col">
    <!-- TopNavBar -->
    <x-navbar />
    <main class="mx-auto flex w-full max-w-[960px] flex-1 flex-col px-4 py-10">
      <!-- HeroSection -->
      <div class="w-full @container">
        <div class="p-0 @[480px]:p-4">
          <div
            class="flex min-h-[480px] flex-col items-center justify-center gap-6 rounded-xl bg-cover bg-center bg-no-repeat p-4 @[480px]:gap-8"
            data-alt="A soft-focus, warm-toned lifestyle shot of cozy, colorful crochet blankets and pillows arranged on a comfortable sofa."
            style="background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url('https://lh3.googleusercontent.com/aida-public/AB6AXuADq5WNQfesSAJVHoWUH6KCbPEymuLiAek01r5h9SwOoLVzw8qnSwy3-Z60t9xECD6e2J852ZaUMOlaEUWBGSGnZPUB2mCIy-hNs6oVv28MpnTV4bGozmFQVorhkVpfIQjBcvT55kdrX6kG-Py4Zq3MQVg2T8_LBqheNkA_3KAkrTR8_RCaNu9fv3QR2E_Y3IRTwF75TOdJtGU3-O-R5xEuwV42wARHbrr1HPF9jkqNeZ_Um_FIC_FifMi68l5K6q4IREyhXzwEBA6n');">
            <div class="flex flex-col gap-2 text-center">
              <h1 class="text-4xl font-black leading-tight tracking-[-0.033em] text-white @[480px]:text-5xl">About
                MascheNSoul – Handmade With Love</h1>
              <h2 class="text-sm font-normal leading-normal text-white @[480px]:text-base">Discover the passion and care
                woven into every stitch.</h2>
            </div>
            <button
              class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-xl bg-primary px-4 text-sm font-bold leading-normal tracking-[0.015em] text-white transition-transform hover:scale-105 h-10 @[480px]:h-12 @[480px]:px-5 @[480px]:text-base">
              <span class="truncate">Shop Our Creations</span>
            </button>
          </div>
        </div>
      </div>
      <!-- Our Story Section -->
      <div class="flex flex-col gap-12 py-16">
        <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-2 md:gap-12">
          <div class="w-full overflow-hidden rounded-xl">
            <img class="h-full w-full object-cover"
              data-alt="A friendly, smiling crochet artist sitting in a well-lit room, surrounded by colorful yarns and works-in-progress."
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXZjU-32FQLYjY1KEyHGpuzEKFolrO5cfDEAX3a46bGu5Fkhpln7Hg_t_1sJzftYBAkmtWly_AINbaJFSfyM9M0qRGKnQO1RoMMsIFOeIgBiiDy_SLeh-s5BjbpclVqbK3sfkmpZWcHZZhfXYaBPmNWXuouPua64Z-dZjwRx-kicLjzeDKLUsPRHPbWA75169W-M2CP_NTf39N5vCa5kFV687d1lwXlof9vzJP5JD0ClpS3OZIu5vOk7C-3dcgaetKnLUjIOSns9PE" />
          </div>
          <div class="flex flex-col gap-4">
            <h2
              class="text-[32px] font-bold leading-tight tracking-tight text-text-light-primary dark:text-text-dark-primary">
              Our Story</h2>
            <p
              class="max-w-[720px] text-base font-normal leading-normal text-text-light-secondary dark:text-text-dark-secondary">
              MascheNSoul began with a single hook and a ball of yarn, born from a lifelong passion for creating
              beautiful, handcrafted items that bring joy. It's a story of patience, creativity, and the love of making
              something truly special by hand. Every piece tells a part of this journey.</p>
          </div>
        </div>
      </div>
      <!-- Our Creations Gallery -->
      <div class="flex flex-col gap-4 py-10">
        <h2
          class="text-center text-[22px] font-bold leading-tight tracking-[-0.015em] text-text-light-primary dark:text-text-dark-primary">
          Our Creations</h2>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
          <div class="aspect-square w-full rounded-xl bg-cover bg-center bg-no-repeat"
            data-alt="A cute, colorful amigurumi crochet octopus with big friendly eyes."
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAex6Fb3uXBEtr8Nnp7iQrAX_FyOgyiynBbmtQ5zPaJI7yNg6kynC0OmhqBy03pp2hrhJfz-t-u3bSLfUtPfc7WkNvI4D8weQ1MKQLLXYFZkT9wwY1EnktFpVqvu0zGBH6xyMKdxiCKHQlnY19chcXWx0t5WjPZ0FRNfo03Xdo8hy5OFXE2Lf2JwZxi5dlX6iJrK9o2au9Lre-ndVAaN3zDMJLiatingTFH_lGcs18F2JWT_A__12Jgoy7U9vdchTkcBxo1sIDz7UsP');">
          </div>
          <div class="aspect-square w-full rounded-xl bg-cover bg-center bg-no-repeat"
            data-alt="A beautifully crafted, warm-toned crochet beanie with a pom-pom."
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA9pT1Cp6Z_1QD-euaZsta1vPytO_YTnzs-vHqSMnhpQd3OItrgVRtNJBbyJHq0G4RZcFE-lQhhyZMSyRsh8eUptdoJ6bJtGG6J5bEYpPnNkALI-NPmUjqDiFk_bqMg4rGrZ6uaCG5te3SYMoVRlxJumBsBGSY15j6IH8lLCBjsSjI7ANoxXTLCbZB-aU5nHPZn_Qr92q5vX6LQUPLbC9COQNETjL5fzfw0j_NNDGvplXwNbUpvmNjw9ud3cw7B7yAlVLGF8gSl2KNR');">
          </div>
          <div class="aspect-square w-full rounded-xl bg-cover bg-center bg-no-repeat"
            data-alt="A detailed shot of an intricate, multi-colored crochet granny square blanket."
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDEB3hssrEYMnNwo6prizk5r7Jij3PAqAxeeiiCpr5e8Glje4Cygl8HL-lKOOGS6JZvGAnpRLCxy0vNfVNVxkloHrQQnJ_GsrHA0IJlhK4CB833TSqiBIaIycti3kDHFnWxDWYGB-e8aFALddhL7TUWbR4t35KAj3eS3bk38cCRC4z1wMrHWrR67OgTy-uRwDfEUJBAbd8xNC59zkI3GmgzCaC_Ya3GmbenxYeJMNGkw-8F-r6ehK0-TVBXeH0ugFE7LhuX1dOAhCEz');">
          </div>
          <div class="aspect-square w-full rounded-xl bg-cover bg-center bg-no-repeat"
            data-alt="A set of delicate crochet coasters in pastel colors on a wooden table."
            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuA7Cuik0CqtNwG73P6Eb8gFlDU5SE9XflRxy-bSzbkZ_b1VNAKJXMw3Ia_199A5Um93eYclsjsUfUGQbN2RYveHlcsZRzKy2wfvjrmbRfsn30QAM5c4NQ4yevS_Xi3Qn_D6oNHWRyxb4iYAFW5IiOlEJH6ftbgGWtasoskRIrl66KdfioZ6Oqhv6_QwJE-G7rjnW0URPdd8OwE8fa1Fgo4zClJm8ZS0in5YYT6kZNHQ7Sz8KAn8sv41mRKYIIoaG6tN6OVnFb6sdPVq');">
          </div>
        </div>
      </div>
      <!-- Mission & Values Section -->
      <div class="flex flex-col gap-8 py-16">
        <div class="flex flex-col gap-2 text-center">
          <h2
            class="text-[22px] font-bold leading-tight tracking-[-0.015em] text-text-light-primary dark:text-text-dark-primary">
            Our Mission &amp; Values</h2>
          <p class="mx-auto max-w-2xl text-text-light-secondary dark:text-text-dark-secondary">We believe in the beauty
            of handmade and the joy it brings. Our mission is to create high-quality, sustainable crochet items that add
            a touch of warmth and personality to your life.</p>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
          <div
            class="flex flex-col items-center gap-4 rounded-xl bg-surface-light p-6 text-center shadow-sm dark:bg-surface-dark">
            <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
              <span class="material-symbols-outlined text-3xl"> workspace_premium </span>
            </div>
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Quality Craftsmanship</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">Every stitch is made with
              meticulous care and attention to detail, ensuring a beautiful and durable final product.</p>
          </div>
          <div
            class="flex flex-col items-center gap-4 rounded-xl bg-surface-light p-6 text-center shadow-sm dark:bg-surface-dark">
            <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
              <span class="material-symbols-outlined text-3xl"> spa </span>
            </div>
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Sustainable Materials</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">We prioritize using eco-friendly
              and high-quality yarns that are gentle on the planet and soft to the touch.</p>
          </div>
          <div
            class="flex flex-col items-center gap-4 rounded-xl bg-surface-light p-6 text-center shadow-sm dark:bg-surface-dark">
            <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
              <span class="material-symbols-outlined text-3xl"> favorite </span>
            </div>
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Made with Joy</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">Our passion for crochet is poured
              into every creation, making each item a unique piece of art crafted with love.</p>
          </div>
        </div>
      </div>
      <!-- Our Handmade Process Section -->
      <div class="flex flex-col gap-8 py-10">
        <div class="flex flex-col gap-2 text-center">
          <h2
            class="text-[22px] font-bold leading-tight tracking-[-0.015em] text-text-light-primary dark:text-text-dark-primary">
            Our Handmade Process</h2>
          <p class="mx-auto max-w-2xl text-text-light-secondary dark:text-text-dark-secondary">From a spark of an idea
            to a beautifully packaged creation, see the journey each MascheNSoul piece takes.</p>
        </div>
        <div class="relative grid grid-cols-1 gap-8 md:grid-cols-5">
          <div
            class="absolute left-1/2 top-5 hidden h-px w-4/5 -translate-x-1/2 border-t-2 border-dashed border-primary/30 md:block">
          </div>
          <div class="relative z-10 flex flex-col items-center gap-3 text-center">
            <div
              class="flex size-10 items-center justify-center rounded-full border-2 border-primary bg-background-light text-primary dark:bg-background-dark">
              <span class="font-bold">1</span>
            </div>
            <h3 class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Idea</h3>
            <p class="text-xs text-text-light-secondary dark:text-text-dark-secondary">Inspiration strikes, and a new
              design is born.</p>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-3 text-center">
            <div
              class="flex size-10 items-center justify-center rounded-full border-2 border-primary bg-background-light text-primary dark:bg-background-dark">
              <span class="font-bold">2</span>
            </div>
            <h3 class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Yarn Selection</h3>
            <p class="text-xs text-text-light-secondary dark:text-text-dark-secondary">Choosing the perfect color and
              texture.</p>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-3 text-center">
            <div
              class="flex size-10 items-center justify-center rounded-full border-2 border-primary bg-background-light text-primary dark:bg-background-dark">
              <span class="font-bold">3</span>
            </div>
            <h3 class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Crocheting</h3>
            <p class="text-xs text-text-light-secondary dark:text-text-dark-secondary">The magic happens, stitch by
              stitch.</p>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-3 text-center">
            <div
              class="flex size-10 items-center justify-center rounded-full border-2 border-primary bg-background-light text-primary dark:bg-background-dark">
              <span class="font-bold">4</span>
            </div>
            <h3 class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Assembly</h3>
            <p class="text-xs text-text-light-secondary dark:text-text-dark-secondary">Bringing all the pieces together.
            </p>
          </div>
          <div class="relative z-10 flex flex-col items-center gap-3 text-center">
            <div
              class="flex size-10 items-center justify-center rounded-full border-2 border-primary bg-background-light text-primary dark:bg-background-dark">
              <span class="font-bold">5</span>
            </div>
            <h3 class="text-sm font-bold text-text-light-primary dark:text-text-dark-primary">Packaging</h3>
            <p class="text-xs text-text-light-secondary dark:text-text-dark-secondary">Sending it off with care to its
              new home.</p>
          </div>
        </div>
      </div>
      <!-- Why Customers Love Us Section -->
      <div class="flex flex-col gap-8 py-16">
        <div class="flex flex-col gap-2 text-center">
          <h2
            class="text-[22px] font-bold leading-tight tracking-[-0.015em] text-text-light-primary dark:text-text-dark-primary">
            Why Our Customers Love Us</h2>
        </div>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
          <div class="flex flex-col gap-3 rounded-xl bg-surface-light p-6 shadow-sm dark:bg-surface-dark">
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Unique Custom Designs</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">"I adore my custom-made plushie!
              The artist brought my idea to life perfectly, and the quality is amazing. It’s so special to have
              something one-of-a-kind."</p>
          </div>
          <div class="flex flex-col gap-3 rounded-xl bg-surface-light p-6 shadow-sm dark:bg-surface-dark">
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Exceptional Quality</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">"The craftsmanship is top-notch.
              You can feel the love and effort that went into my blanket. It's so soft and has held up beautifully.
              Worth every penny!"</p>
          </div>
          <div class="flex flex-col gap-3 rounded-xl bg-surface-light p-6 shadow-sm dark:bg-surface-dark">
            <h3 class="font-bold text-text-light-primary dark:text-text-dark-primary">Personal Touch</h3>
            <p class="text-sm text-text-light-secondary dark:text-text-dark-secondary">"The packaging was so cute, and
              the handwritten note made my day. It felt like receiving a gift from a friend. I will definitely be a
              returning customer."</p>
          </div>
        </div>
      </div>
    </main>
    <x-footer />
  </div>
</body>

</html>