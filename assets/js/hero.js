

  let isLogin = true;

  function toggleForm() {
    const formTitle = document.getElementById('form-title');
    const authForm = document.getElementById('auth-form');
    const toggleText = document.getElementById('toggle-text');

    if (isLogin) {
      formTitle.textContent = "Sign Up";
      authForm.action = "signup.php";
      authForm.innerHTML = `
        <input type="text" name="name" placeholder="Full Name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
          Sign Up
        </button>
      `;
      toggleText.innerHTML = `Already have an account? 
        <button onclick="toggleForm()" class="text-blue-600 font-medium hover:underline">Login</button>`;
    } else {
      formTitle.textContent = "Login";
      authForm.action = "login.php";
      authForm.innerHTML = `
        <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
          Login
        </button>
      `;
      toggleText.innerHTML = `Don't have an account? 
        <button onclick="toggleForm()" class="text-blue-600 font-medium hover:underline">Sign Up</button>`;
    }

    isLogin = !isLogin;
  }
