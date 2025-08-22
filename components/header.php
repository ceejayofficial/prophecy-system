<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Prophecy Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }

    /* Mobile menu animation */
    #mobile-menu {
      transition: opacity 0.3s ease;
      opacity: 0;
      pointer-events: none;
    }

    #mobile-menu:not(.hidden) {
      opacity: 1;
      pointer-events: auto;
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">

<!-- Header -->
<header class="bg-white shadow-md fixed w-full top-0 z-50 border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
    <!-- Title -->
    <h1 class="text-2xl font-bold text-green-700">
      Prophecy Management System
    </h1>

    <!-- Mobile Menu Toggle Button -->
    <button
      id="menu-toggle"
      class="md:hidden focus:outline-none z-50"
      aria-label="Toggle menu"
    >
      <svg
        id="menu-open"
        class="h-6 w-6 text-yellow-600"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"
        />
      </svg>
      <svg
        id="menu-close"
        class="h-6 w-6 text-yellow-600 hidden"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M6 18L18 6M6 6l12 12"
        />
      </svg>
    </button>

    <!-- Desktop Navigation -->
    <nav class="hidden md:flex space-x-6">
      <a
        href="#nation-prophecy"
        class="hover:text-red-600 font-medium transition-colors duration-200"
        >Prophecies</a
      >
      <a
        href="#public-insights"
        class="hover:text-green-700 font-medium transition-colors duration-200"
        > Insights</a
      >
      <a
        href="#community-visions"
        class="hover:text-yellow-600 font-medium transition-colors duration-200"
        > Visions</a
      >
      <a
        href="#get-involved"
        class="hover:text-black font-medium transition-colors duration-200"
        >Get Involved</a
      >
    </nav>
  </div>

  <!-- Fullscreen Mobile Menu -->
  <div
    id="mobile-menu"
    class="fixed inset-0 bg-white flex flex-col justify-center items-center space-y-8 text-xl font-semibold z-40 md:hidden hidden"
  >
    <a href="#nation-prophecy" class="hover:text-red-600 transition-colors duration-200">Prophecies</a>
    <a href="#public-insights" class="hover:text-green-700 transition-colors duration-200"> Insights</a>
    <a href="#community-visions" class="hover:text-yellow-600 transition-colors duration-200"> Visions</a>
    <a href="#get-involved" class="hover:text-black transition-colors duration-200">Get Involved</a>
  </div>
</header>

</body>
</html>
