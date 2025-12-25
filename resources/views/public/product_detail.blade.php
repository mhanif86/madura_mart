<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - UMKM Local</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                UMKM Local
            </a>
            <a href="/" class="text-gray-600 hover:text-blue-600 font-medium flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Home
            </a>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-12">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="flex flex-col md:flex-row">
                <!-- Image Gallery -->
                <div class="w-full md:w-1/2 bg-gray-100 p-8">
                    @if($product->images->count() > 0)
                        @php
                            $firstImage = $product->images->first()->image_path;
                            $mainImageUrl = \Illuminate\Support\Str::startsWith($firstImage, ['http', 'https']) ? $firstImage : asset('storage/' . $firstImage);
                        @endphp
                        <div class="mb-4 rounded-xl overflow-hidden shadow-lg">
                            <img src="{{ $mainImageUrl }}" alt="{{ $product->name }}" class="w-full h-96 object-cover" id="mainImage">
                        </div>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($product->images as $image)
                                @php
                                    $imgUrl = \Illuminate\Support\Str::startsWith($image->image_path, ['http', 'https']) ? $image->image_path : asset('storage/' . $image->image_path);
                                @endphp
                                <button onclick="document.getElementById('mainImage').src='{{ $imgUrl }}'" class="rounded-lg overflow-hidden border-2 border-transparent hover:border-blue-500 focus:outline-none focus:border-blue-500 transition">
                                    <img src="{{ $imgUrl }}" class="w-full h-20 object-cover">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-xl text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="w-full md:w-1/2 p-8 md:p-12">
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($product->categories as $category)
                                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">{{ $category->name }}</span>
                            @endforeach
                        </div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        <div class="flex items-center gap-2 text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="font-medium">{{ $product->umkm->name }}</span>
                        </div>
                    </div>

                    <div class="mb-8">
                        <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500 mt-1">Stock: {{ $product->stock }} available</p>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Seller Information</h3>
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-gray-600">{{ $product->umkm->address }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <p class="text-gray-600">{{ $product->umkm->contact }}</p>
                            </div>
                        </div>
                    </div>

                    @php
                        $phoneNumber = $product->umkm->contact;
                        // Basic formatting: remove non-digits, replace leading 0 with 62 if needed
                        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
                        if (str_starts_with($phoneNumber, '0')) {
                            $phoneNumber = '62' . substr($phoneNumber, 1);
                        }
                        
                        $message = "Halo, saya tertarik dengan produk '{$product->name}' yang ada di UMKM Local.";
                        $whatsappUrl = "https://wa.me/{$phoneNumber}?text=" . urlencode($message);
                    @endphp

                    <a href="{{ $whatsappUrl }}" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-green-200 transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Contact Seller via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-12">
        <div class="container mx-auto px-6">
            <div class="text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} UMKM Local. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
