<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login – Insight Me</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-sky-50 to-white dark:from-gray-900 dark:to-gray-800 flex items-center justify-center p-6">

  <div class="w-full max-w-md bg-white dark:bg-gray-900 rounded-3xl shadow-lg border border-sky-100 dark:border-gray-700 p-8">
    <h2 class="text-2xl font-bold text-sky-700 dark:text-sky-400 mb-6 text-center">Login to Insight Me</h2>

    @if($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="mb-4">
        <label class="block text-slate-600 dark:text-gray-300 mb-1">Email</label>
        <input type="email" name="email" required
               class="w-full border border-sky-200 dark:border-gray-700 rounded-xl p-2 focus:ring-2 focus:ring-sky-400 dark:bg-gray-800 dark:text-gray-100">
      </div>

      <div class="mb-4">
        <label class="block text-slate-600 dark:text-gray-300 mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full border border-sky-200 dark:border-gray-700 rounded-xl p-2 focus:ring-2 focus:ring-sky-400 dark:bg-gray-800 dark:text-gray-100">
      </div>

      <button type="submit"
              class="w-full py-2 rounded-xl bg-sky-600 text-white hover:bg-sky-700 transition">
        Log In
      </button>

      <p class="text-sm text-center text-slate-500 dark:text-gray-400 mt-4">
        Don't have an account? <a href="{{ route('register') }}" class="text-sky-600 hover:underline">Sign up</a>
      </p>
    </form>
  </div>
</body>
</html>
