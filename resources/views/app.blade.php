<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hospital Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>

<body class="bg-gray-50 text-gray-800">

  @include('layouts.header')

  <main class="container mx-auto px-4 py-8">
    @include('layouts.about')
    @include('layouts.centres_of_excellence')
    @include('partials.book_appointment')
    @include('partials.departments')

  </main>
  @yield('content')
  @include('layouts.footer')


</body>

</html>