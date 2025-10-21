<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo e($title); ?> - Budget</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/assets/main.css" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-indigo-50 font-['Outfit']">

  <header class="bg-indigo-900 relative">
    <!-- Main Navigation Bar -->
    <nav class="mx-auto flex container items-center justify-between p-4 lg:px-8" aria-label="Global">
      <!-- Logo -->
      <div class="flex">
        <a href="/" class="-m-1.5 p-1.5 text-white text-2xl font-bold">
          Budget
        </a>
      </div>

      <!-- Hidden checkbox to control menu state -->
      <input type="checkbox" id="mobile-menu-toggle" class="hidden peer">

      <!-- Mobile Menu Button (Hamburger) - Now a label for the checkbox -->
      <label for="mobile-menu-toggle" class="flex lg:hidden -m-2.5 items-center justify-center rounded-md p-2.5 text-gray-300 hover:text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white cursor-pointer">
        <span class="sr-only">Open main menu</span>
        <svg class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
      </label>

      <!-- Desktop Navigation Links -->
      <div class="hidden lg:flex lg:gap-x-10 items-center">
        <a href="/about" class="text-sm font-semibold leading-6 text-gray-300 hover:text-white transition">About</a>
        <?php if (isset($_SESSION['user'])) : ?>
          <a href="/logout" class="text-sm font-semibold leading-6 text-gray-300 hover:text-white transition flex items-center gap-x-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            Logout
          </a>
        <?php else : ?>
          <a href="/login" class="text-sm font-semibold leading-6 text-gray-300 hover:text-white transition">Login</a>
          <a href="/register" class="text-sm font-semibold leading-6 text-gray-300 hover:text-white transition">Register</a>
        <?php endif; ?>
      </div>

      <!-- Mobile Menu Panel -->
      <!-- The 'peer-checked:' utility changes the display when the checkbox peer is checked -->
      <div class="hidden peer-checked:block fixed inset-0 z-10 lg:hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black bg-opacity-25"></div> <!-- Overlay -->
        <div class="fixed inset-y-0 right-0 z-20 w-full overflow-y-auto bg-indigo-900 px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-white/10">
          <div class="flex items-center justify-between">
            <a href="/" class="-m-1.5 p-1.5 text-white text-2xl font-bold">
              Budget
            </a>
            <!-- The close button is also a label that un-checks the checkbox -->
            <label for="mobile-menu-toggle" class="-m-2.5 rounded-md p-2.5 text-gray-300 hover:text-white cursor-pointer">
              <span class="sr-only">Close menu</span>
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </label>
          </div>
          <div class="mt-6 flow-root">
            <div class="-my-6 divide-y divide-gray-500/25">
              <div class="space-y-2 py-6">
                <a href="/about" class="-mx-3 block rounded-lg px-3 py-2 text-base font-semibold leading-7 text-gray-300 hover:bg-indigo-800 hover:text-white">About</a>
              </div>
              <div class="py-6">
                <?php if (isset($_SESSION['user'])) : ?>
                  <a href="/logout" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold leading-7 text-gray-300 hover:bg-indigo-800 hover:text-white">Logout</a>
                <?php else : ?>
                  <a href="/login" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold leading-7 text-gray-300 hover:bg-indigo-800 hover:text-white">Login</a>
                  <a href="/register" class="-mx-3 block rounded-lg px-3 py-2.5 text-base font-semibold leading-7 text-gray-300 hover:bg-indigo-800 hover:text-white">Register</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

    </nav>
  </header>
  <!-- End Header -->