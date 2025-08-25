<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ForestGuard - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
{{-- ===== RESPONSIVE BACKGROUND CLASSES ADDED HERE ===== --}}

<body class="bg-cover bg-center bg-no-repeat"
    style="background-image: url('https://placehold.co/1920x1080/2c5e3f/f8f9fa?text=ForestGuard');">

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white bg-opacity-90 p-10 rounded-2xl shadow-2xl w-full max-w-md text-center">
            <i class="fas fa-tree text-5xl text-green-800 mb-4"></i>
            <h1 class="text-3xl font-bold text-green-900 mb-2">ForestGuard</h1>
            <p class="text-gray-600 mb-8">Analytics & Operations Dashboard</p>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ $errors->first('msg') }}</span>
                </div>
            @endif

            <form id="login-form" method="POST" action="{{ route('login.post') }}">
                @csrf

                {{-- ===== FIELD CHANGED FROM USERNAME TO PHONE ===== --}}
                <div class="mb-4 text-left">
                    <label for="phone" class="block text-gray-700 mb-1">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        placeholder="Enter your phone number" maxlength="10" pattern="\d{10}"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                        required>
                </div>


                <div class="mb-6 text-left">
                    <label for="password" class="block text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                        required>
                </div>
                <button type="submit"
                    class="w-full bg-green-700 text-white py-3 rounded-lg font-semibold hover:bg-green-800 transition duration-300">Login</button>
            </form>
        </div>
    </div>

</body>

</html>