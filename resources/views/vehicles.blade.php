<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicles Calculator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 w-full max-w-lg">
            <h1 class="text-2xl font-semibold mb-4">Vehicle Requirement</h1>
            <p class="text-gray-600 mb-6">
                Enter passenger count to see how many vehicles (5 seats each) are needed.
            </p>
            <form method="GET" action="{{ route('vehicles.index') }}" class="space-y-4">
                <div>
                    <label for="passengers" class="block text-sm font-medium text-gray-700">Passengers</label>
                    <input
                        type="number"
                        min="0"
                        name="passengers"
                        id="passengers"
                        value="{{ old('passengers', $passengers) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="e.g., 12"
                        required
                    >
                </div>
                <div class="flex items-center justify-between">
                    <button
                        type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Calculate
                    </button>
                    <a href="{{ url('/') }}" class="text-sm text-gray-500 hover:text-gray-700">Back to home</a>
                </div>
            </form>

            @if(!is_null($vehicles))
                <div class="mt-6 p-4 bg-indigo-50 border border-indigo-100 rounded">
                    <p class="text-indigo-800 font-semibold">
                        Vehicles required: {{ $vehicles }}
                    </p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

