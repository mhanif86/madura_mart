<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMKM Local - Discover Best Local Products</title>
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
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-gray-600 hover:text-blue-600 font-medium">Home</a>
                <a href="#products" class="text-gray-600 hover:text-blue-600 font-medium">Products</a>
                <a href="#categories" class="text-gray-600 hover:text-blue-600 font-medium">Categories</a>
            </div>
            <div class="flex items-center space-x-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('owner.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-50 text-red-600 hover:bg-red-100 px-4 py-2 rounded-full font-medium transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full font-medium transition shadow-lg shadow-blue-200">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="container mx-auto px-6 py-20 md:py-32 flex flex-col-reverse md:flex-row items-center">
            <div class="w-full md:w-1/2 md:pr-12">
                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6 text-gray-900">
                    Support Local, <br>
                    <span class="text-blue-600">Grow Together.</span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    Discover unique products from local UMKMs. From handmade crafts to delicious culinary delights, find everything you need while empowering local businesses.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#products" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold text-center transition shadow-lg shadow-blue-200">
                        Explore Products
                    </a>
                    <a href="{{ route('register') }}" class="bg-white border border-gray-200 hover:border-blue-600 hover:text-blue-600 text-gray-700 px-8 py-3 rounded-full font-semibold text-center transition">
                        Join as Seller
                    </a>
                </div>
            </div>
            <div class="w-full md:w-1/2 mb-12 md:mb-0">
                <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Local Business" class="rounded-2xl shadow-2xl transform md:rotate-3 hover:rotate-0 transition duration-500">
            </div>
        </div>
    </div>

    <!-- Search & Categories Section -->
    <div id="categories" class="bg-gray-50 py-16">
        <div class="container mx-auto px-6">
            <div class="bg-white rounded-2xl shadow-xl p-8 -mt-24 relative z-10">
                <form action="/" method="GET" class="flex flex-col md:flex-row gap-4 mb-8">
                    <div class="flex-grow relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 absolute left-4 top-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" placeholder="Search for products or UMKMs..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-3 rounded-xl font-semibold transition">
                        Search
                    </button>
                </form>

                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Browse by Category</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="/" class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('category') ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            All
                        </a>
                        @foreach($categories as $category)
                            <a href="/?category={{ $category->slug }}" class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('category') == $category->slug ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div id="products" class="py-16">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Products</h2>
                    <p class="text-gray-600">Handpicked items just for you.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 overflow-hidden flex flex-col h-full">
                        <a href="{{ route('products.show', $product->id) }}" class="block relative overflow-hidden">
                            <div class="aspect-w-4 aspect-h-3 bg-gray-200">
                                @if($product->images->count() > 0)
                                    @php
                                        $imagePath = $product->images->first()->image_path;
                                        $imageUrl = \Illuminate\Support\Str::startsWith($imagePath, ['http', 'https']) 
                                            ? $imagePath 
                                            : asset('storage/' . $imagePath);
                                    @endphp
                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="object-cover w-full h-64 transform group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="flex items-center justify-center h-64 text-gray-400 bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-gray-900 shadow-sm">
                                {{ $product->umkm->name }}
                            </div>
                        </a>
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="mb-2">
                                @foreach($product->categories->take(1) as $cat)
                                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">{{ $cat->name }}</span>
                                @endforeach
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">
                                <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                            </h3>
                            <p class="text-gray-500 text-sm line-clamp-2 mb-4 flex-grow">{{ $product->description }}</p>
                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                                <span class="text-xl font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $product->id) }}" class="text-blue-600 hover:bg-blue-50 p-2 rounded-full transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-1 md:col-span-2">
                    <a href="/" class="text-2xl font-bold flex items-center gap-2 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        UMKM Local
                    </a>
                    <p class="text-gray-400 max-w-sm">
                        Empowering local businesses to reach a wider audience. Find the best local products here.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/" class="hover:text-white transition">Home</a></li>
                        <li><a href="#products" class="hover:text-white transition">Products</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>support@umkmlocal.id</li>
                        <li>+62 812 3456 7890</li>
                        <li>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} UMKM Local. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
