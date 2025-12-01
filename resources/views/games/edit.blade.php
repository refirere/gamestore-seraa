<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game - GameStore</title>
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

    <div class="max-w-4xl mx-auto py-6 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Game: {{ $game->name }}</h2>
            
            <form action="{{ route('games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Game Name -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Game Name *</label>
                    <input type="text" name="name" value="{{ $game->name }}" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded">
                </div>

                <!-- Price & Stock -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Price ($) *</label>
                        <input type="number" name="price" value="{{ $game->price }}" step="0.01" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Stock *</label>
                        <input type="number" name="stock" value="{{ $game->stock }}" min="0" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                </div>

                <!-- Developer & Publisher -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Developer *</label>
                        <input type="text" name="developer" value="{{ $game->developer }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Publisher *</label>
                        <input type="text" name="publisher" value="{{ $game->publisher }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                </div>

                <!-- Platform & Genre -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Platform *</label>
                        <select name="platform" required class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="PC" <?php echo $game->platform == 'PC' ? 'selected' : ''; ?>>PC</option>
                            <option value="PlayStation 5" <?php echo $game->platform == 'PlayStation 5' ? 'selected' : ''; ?>>PlayStation 5</option>
                            <option value="Xbox Series X" <?php echo $game->platform == 'Xbox Series X' ? 'selected' : ''; ?>>Xbox Series X</option>
                            <option value="Nintendo Switch" <?php echo $game->platform == 'Nintendo Switch' ? 'selected' : ''; ?>>Nintendo Switch</option>
                            <option value="Mobile" <?php echo $game->platform == 'Mobile' ? 'selected' : ''; ?>>Mobile</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Genre *</label>
                        <input type="text" name="genre" value="{{ $game->genre }}" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                </div>

                <!-- Release Date -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Release Date *</label>
                    <?php
                    $release_date = $game->release_date;
                    if ($release_date instanceof \Carbon\Carbon) {
                        $formatted_date = $release_date->format('Y-m-d');
                    } else {
                        $formatted_date = $release_date;
                    }
                    ?>
                    <input type="date" name="release_date" value="<?php echo $formatted_date; ?>" required
                           class="w-full px-3 py-2 border border-gray-300 rounded">
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Description *</label>
                    <textarea name="description" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded">{{ $game->description }}</textarea>
                </div>

                <!-- Current Image -->
                @if($game->image)
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Current Image</label>
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" 
                         class="w-32 h-32 object-cover rounded border">
                </div>
                @endif

                <!-- New Image -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Change Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded">
                    <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image</p>
                </div>

                <!-- Featured -->
                <div class="mb-6">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" 
                               class="rounded border-gray-300 text-blue-600"
                               <?php echo $game->is_featured ? 'checked' : ''; ?>>
                        <span class="ml-2 text-gray-600">Feature this game</span>
                    </label>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('games.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        Update Game
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>