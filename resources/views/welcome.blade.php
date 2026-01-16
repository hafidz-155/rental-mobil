@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <svg class="hidden lg:block absolute right-0 inset-y-0 h-full w-48 text-white transform translate-x-1/2" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="50,0 100,0 50,100 0,100" />
            </svg>

            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Temukan Mobil Impian</span>
                        <span class="block text-blue-600 xl:inline">Untuk Perjalanan Anda</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Nikmati perjalanan yang nyaman dan aman dengan armada terbaik kami. Harga kompetitif, pelayanan ramah, dan proses sewa yang mudah.
                    </p>

                    <!-- Search Form -->
                    <div class="mt-8 sm:max-w-xl sm:mx-auto lg:mx-0">
                        <form action="{{ route('cars.index') }}" method="GET" class="sm:flex">
                            <div class="min-w-0 flex-1">
                                <label for="search" class="sr-only">Cari Mobil</label>
                                <input id="search" type="text" name="search" placeholder="Cari merk atau nama mobil..." class="block w-full px-4 py-3 rounded-md border-0 text-base text-gray-900 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 focus:border-blue-600">
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <button type="submit" class="block w-full py-3 px-4 rounded-md shadow bg-blue-600 text-white font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 focus:ring-offset-gray-900">
                                    Cari
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="{{ route('cars.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10 transition duration-150 ease-in-out">
                                Mulai Sewa
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="#featured-cars" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 md:py-4 md:text-lg md:px-10 transition duration-150 ease-in-out">
                                Lihat Pilihan
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1950&q=80" alt="Luxury Car">
    </div>
</div>

<!-- Features Section -->
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Kenapa Memilih Kami?</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Cara Lebih Baik untuk Sewa Mobil
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 lg:mx-auto">
                Kami menyediakan layanan terbaik untuk memastikan kepuasan dan kenyamanan perjalanan Anda.
            </p>
        </div>

        <div class="mt-10">
            <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-10">
                <div class="relative">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                            <i class="fas fa-car text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Armada Terbaru</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Mobil-mobil kami selalu dalam kondisi prima, terawat, dan model terbaru untuk kenyamanan Anda.
                    </dd>
                </div>

                <div class="relative">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                            <i class="fas fa-tags text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Harga Terbaik</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Penawaran harga yang kompetitif dan transparan tanpa biaya tersembunyi.
                    </dd>
                </div>

                <div class="relative">
                    <dt>
                        <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-blue-500 text-white">
                            <i class="fas fa-headset text-xl"></i>
                        </div>
                        <p class="ml-16 text-lg leading-6 font-medium text-gray-900">Layanan 24/7</p>
                    </dt>
                    <dd class="mt-2 ml-16 text-base text-gray-500">
                        Tim support kami siap membantu Anda kapanpun Anda membutuhkan bantuan.
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>

<!-- Featured Cars Section -->
<div id="featured-cars" class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-base text-blue-600 font-semibold tracking-wide uppercase">Pilihan Terbaik</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                Mobil Populer Saat Ini
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
            @foreach($featuredCars as $car)
            <div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden flex flex-col">
                <div class="aspect-w-16 aspect-h-9 bg-gray-200 group-hover:opacity-90 transition-opacity">
                    @if($car->image)
                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-48 object-cover object-center">
                    @else
                        <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&q=80&w=800" alt="Default Car" class="w-full h-48 object-cover object-center">
                    @endif
                </div>
                
                <div class="flex-1 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start">
                            <h3 class="text-lg font-bold text-gray-900">
                                <a href="{{ route('cars.show', $car->slug) }}">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $car->name }}
                                </a>
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $car->brand->name ?? 'Brand' }}
                            </span>
                        </div>
                        
                        <div class="mt-4 flex items-center gap-4 text-sm text-gray-500">
                            <div class="flex items-center gap-1">
                                <i class="fas fa-calendar"></i> {{ $car->year }}
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-chair"></i> 4 Seats
                            </div>
                            <div class="flex items-center gap-1">
                                <i class="fas fa-gas-pump"></i> Petrol
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Mulai dari</p>
                            <p class="text-xl font-bold text-blue-600">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}<span class="text-sm text-gray-500 font-normal">/hari</span></p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-full text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-10 text-center">
            <a href="{{ route('cars.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                Lihat Semua Mobil <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="bg-white py-16 lg:py-24">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative">
            <div class="text-center">
                <h2 class="text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl">
                    Apa Kata Pelanggan Kami
                </h2>
                <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500 sm:mt-4">
                    Kepuasan pelanggan adalah prioritas utama kami.
                </p>
            </div>
            <div class="mt-12 max-w-lg mx-auto grid gap-5 lg:grid-cols-3 lg:max-w-none">
                <!-- Testimonial 1 -->
                <div class="flex flex-col rounded-lg shadow-lg overflow-hidden">
                    <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-600">
                                Liburan Keluarga
                            </p>
                            <div class="block mt-2">
                                <p class="text-xl font-semibold text-gray-900">Sangat Memuaskan</p>
                                <p class="mt-3 text-base text-gray-500">
                                    "Mobil bersih dan wangi. Driver juga sangat ramah. Liburan keluarga jadi menyenangkan tanpa ribet urusan transportasi."
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                    BP
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">
                                    Budi Pratama
                                </p>
                                <div class="flex space-x-1 text-sm text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="flex flex-col rounded-lg shadow-lg overflow-hidden">
                    <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-600">
                                Perjalanan Bisnis
                            </p>
                            <div class="block mt-2">
                                <p class="text-xl font-semibold text-gray-900">Profesional & Tepat Waktu</p>
                                <p class="mt-3 text-base text-gray-500">
                                    "Proses booking sangat cepat. Mobil diantar tepat waktu. Sangat merekomendasikan untuk kebutuhan bisnis."
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                    SW
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">
                                    Sari Wijaya
                                </p>
                                <div class="flex space-x-1 text-sm text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="flex flex-col rounded-lg shadow-lg overflow-hidden">
                    <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-600">
                                Wedding
                            </p>
                            <div class="block mt-2">
                                <p class="text-xl font-semibold text-gray-900">Mobil Mewah & Elegan</p>
                                <p class="mt-3 text-base text-gray-500">
                                    "Sewa Alphard untuk acara pernikahan, unitnya sangat terawat dan mewah. Terima kasih RentalMobil!"
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                    DA
                                </span>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">
                                    Dimas Anggara
                                </p>
                                <div class="flex space-x-1 text-sm text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-blue-700">
    <div class="max-w-2xl mx-auto text-center py-16 px-4 sm:py-20 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
            <span class="block">Siap untuk memulai perjalanan?</span>
            <span class="block text-blue-200">Booking mobil Anda hari ini.</span>
        </h2>
        <p class="mt-4 text-lg leading-6 text-blue-100">
            Dapatkan penawaran spesial untuk penyewaan jangka panjang. Hubungi kami untuk info lebih lanjut.
        </p>
        <a href="{{ route('cars.index') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 sm:w-auto">
            Lihat Semua Mobil
        </a>
    </div>
</div>
@endsection
