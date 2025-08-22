<?php include('components/hero-head.php'); ?>

<body class="bg-gray-100">

<!-- HERO SECTION WITH BACKGROUND IMAGE -->
<section class="h-screen bg-cover bg-center flex items-center justify-center relative" style="background-image: url('assets/img/hero.webp');">
  <!-- Dark overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-60"></div>

  <!-- Main content inside hero -->
  <div class="relative z-10 max-w-6xl w-full px-6 md:px-12 flex flex-col md:flex-row items-center justify-between">
    
    <!-- Left: Hero Text -->
    <div class="text-white md:w-1/2 mb-10 md:mb-0">
      <h1 class="text-4xl md:text-5xl font-bold mb-4">
        Ghana National Prophecy System
      </h1>
      <p class="text-lg md:text-xl font-medium leading-relaxed">
        A national platform to record, manage, and review prophecies concerning the future of Ghana. Ensuring transparency, accountability, and spiritual insight for both leaders and the public.
      </p>
    </div>

    <!-- Right: Login/Signup Form -->
    <div class="bg-white bg-opacity-95 rounded-lg shadow-lg w-full md:w-1/2 max-w-md p-8">
      <h2 id="form-title" class="text-2xl font-semibold text-center text-gray-800 mb-6">Login</h2>
      
      <form id="auth-form" method="POST" action="login.php" class="space-y-4">
        <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
        <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
          Login
        </button>
      </form>

      <div class="mt-4 text-center">
        <p id="toggle-text" class="text-sm text-gray-700">
          Don't have an account?
          <button onclick="toggleForm()" class="text-green-600 font-medium hover:underline">Sign Up</button>
        </p>
      </div>
    </div>

  </div>
</section>

<script src="./assets/js/header.js"></script>

</body>
</html>
