<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->name }} - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- NAVBAR -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">
                        <i class="fas fa-gamepad mr-2"></i>GameStore
                    </h1>
                    <span class="text-blue-200">Admin Panel</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-200">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="{{ route('games.index') }}" class="hover:text-blue-200">
                        <i class="fas fa-list mr-1"></i>Manage Games
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-blue-200">
                            <i class="fas fa-sign-out-alt mr-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-6 px-4">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Game Header -->
            <div class="bg-blue-600 text-white p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold mb-2">{{ $game->name }}</h1>
                        <p class="text-blue-100 text-lg">{{ $game->developer }} • {{ $game->publisher }}</p>
                        <div class="flex flex-wrap gap-2 mt-4">
                            <span class="bg-blue-400 px-3 py-1 rounded-full text-sm">{{ $game->genre }}</span>
                            <span class="bg-green-400 px-3 py-1 rounded-full text-sm">{{ $game->platform }}</span>
                            @if($game->is_featured)
                                <span class="bg-yellow-400 px-3 py-1 rounded-full text-sm">⭐ Featured</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0 text-right">
                        <div class="text-2xl font-bold">${{ number_format($game->price, 2) }}</div>
                        <div class="mt-2">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                {{ $game->stock > 10 ? 'bg-green-500' : ($game->stock > 0 ? 'bg-yellow-500' : 'bg-red-500') }}">
                                {{ $game->stock > 0 ? $game->stock . ' in stock' : 'Out of stock' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Game Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Image -->
                    <div class="lg:col-span-1">
                        @if($game->image)
                            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" 
                                 class="w-full h-64 object-cover rounded-lg shadow-md">
                        @else
                            <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-gamepad text-gray-400 text-6xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="lg:col-span-2">
                        <!-- Description -->
                        <div class="mb-6">
                            <h3 class="text-xl font-semibold text-gray-800 mb-3">Description</h3>
                            <p class="text-gray-600 leading-relaxed">{{ $game->description }}</p>
                        </div>

                        <!-- Game Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div class="space-y-3">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500">Release Date</h4>
                                    <?php
                                    $release_date = $game->release_date;
                                    if ($release_date instanceof \Carbon\Carbon) {
                                        $formatted_date = $release_date->format('F d, Y');
                                    } else {
                                        $formatted_date = date('F d, Y', strtotime($release_date));
                                    }
                                    ?>
                                    <p class="text-lg font-semibold text-gray-800"><?php echo $formatted_date; ?></p>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500">Developer</h4>
                                    <p class="text-lg font-semibold text-gray-800">{{ $game->developer }}</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500">Publisher</h4>
                                    <p class="text-lg font-semibold text-gray-800">{{ $game->publisher }}</p>
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500">Platform</h4>
                                    <p class="text-lg font-semibold text-gray-800">{{ $game->platform }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('games.edit', $game->id) }}" 
                               class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded font-semibold transition duration-200">
                                <i class="fas fa-edit mr-2"></i>Edit Game
                            </a>
                            <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-semibold transition duration-200"
                                        onclick="return confirm('Are you sure you want to delete this game?')">
                                    <i class="fas fa-trash mr-2"></i>Delete Game
                                </button>
                            </form>
                            <a href="{{ route('games.index') }}" 
                               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded font-semibold transition duration-200">
                                <i class="fas fa-arrow-left mr-2"></i>Back to Games
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>