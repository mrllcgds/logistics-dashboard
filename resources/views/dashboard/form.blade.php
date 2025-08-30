<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proximity Alert Checker</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Proximity Alert Checker
            </h2>

            <form action="{{ route('check.proximity') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Warehouse -->
                <div>
                    <label class="block font-medium mb-1">Warehouse Location</label>
                    <input type="text" class="w-full border rounded p-2 bg-gray-100" value="14.5995, 120.9842" disabled>
                </div>
                
                
                <!-- Delivery Latitude -->
                <div>
                    <label for="lat" class="block text-sm font-medium text-gray-700">
                        Delivery Latitude
                    </label>
                    <input type="text" name="lat" id="lat"
                        class="mt-1 w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Enter delivery latitude" required>
                </div>

                <!-- Delivery Longitude -->
                <div>
                    <label for="lng" class="block text-sm font-medium text-gray-700">
                        Delivery Longitude
                    </label>
                    <input type="text" name="lng" id="lng"
                        class="mt-1 w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Enter delivery longitude" required>
                </div>

                <!-- Radius -->
                <div>
                    <label for="radius" class="block text-sm font-medium text-gray-700">
                        Alert Radius (meters)
                    </label>
                    <input type="number" name="radius" id="radius"
                        class="mt-1 w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        value="250" min="1">
                </div>

                <!-- Submit -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-xl shadow transition">
                        Check Proximity
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
