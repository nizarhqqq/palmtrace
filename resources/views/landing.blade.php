<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PalmTrace - Transparansi dan Kepatuhan Ekspor Sawit Indonesia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <x-logo />
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-[#2d6b30]">Home</a>
                    <a href="#features" class="text-gray-700 hover:text-[#2d6b30]">Features</a>
                    <a href="#about" class="text-gray-700 hover:text-[#2d6b30]">About Us</a>
                    <a href="#partners" class="text-gray-700 hover:text-[#2d6b30]">Partners</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-[#2d6b30] font-medium">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-[#f97316] text-white rounded-lg hover:bg-[#ea580c] transition-colors">
                        Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="pt-24 pb-16 bg-gradient-to-br from-white to-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        Transparansi dan Kepatuhan Ekspor Sawit Indonesia
                    </h1>
                    <p class="text-lg text-gray-600 mb-8">
                        Platform digital untuk verifikasi, traceability, dan pelaporan keberlanjutan ekspor sawit Indonesia.
                    </p>
                    <div class="flex gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-3 bg-[#f97316] text-white rounded-lg hover:bg-[#ea580c] transition-colors font-medium">
                            Daftar Sekarang
                        </a>
                        <a href="#features" class="px-8 py-3 border-2 border-[#2d6b30] text-[#2d6b30] rounded-lg hover:bg-[#2d6b30] hover:text-white transition-colors font-medium">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <div class="relative z-10">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%233b9b9f' width='400' height='300' rx='20'/%3E%3Cg fill='%23fff' opacity='0.3'%3E%3Ccircle cx='100' cy='100' r='60'/%3E%3Ccircle cx='300' cy='200' r='80'/%3E%3C/g%3E%3Ctext x='200' y='150' text-anchor='middle' font-size='48' fill='%23fff' font-family='sans-serif' font-weight='bold'%3EPalmTrace%3C/text%3E%3C/svg%3E" alt="PalmTrace Illustration" class="rounded-2xl shadow-2xl">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-72 h-72 bg-[#2d6b30] rounded-full opacity-10"></div>
                    <div class="absolute -top-6 -left-6 w-48 h-48 bg-[#f97316] rounded-full opacity-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Preview -->
    <section id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Features Preview</h2>
                <p class="text-lg text-gray-600">Fitur lengkap untuk mendukung ekspor sawit Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#3b9b9f] bg-opacity-10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#3b9b9f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Input Data Kebun & Sertifikasi</h3>
                    <p class="text-sm text-gray-600">Kelola data kebun dengan GPS dan sertifikasi ISPO/RSPO</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#3b9b9f] bg-opacity-10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#3b9b9f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Upload Dokumen Ekspor Otomatis</h3>
                    <p class="text-sm text-gray-600">Upload CoO, CoA, Bill of Lading dengan validasi AI</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#3b9b9f] bg-opacity-10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#3b9b9f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Verifikasi QR Code PalmTrace</h3>
                    <p class="text-sm text-gray-600">Generate QR code untuk traceability setiap batch</p>
                </div>

                <!-- Feature 4 -->
                <div class="text-center p-6 rounded-lg hover:shadow-lg transition-shadow">
                    <div class="w-16 h-16 bg-[#3b9b9f] bg-opacity-10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#3b9b9f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Dashboard Kepatuhan EUDR™</h3>
                    <p class="text-sm text-gray-600">Monitor kepatuhan dengan peta interaktif dan analytics</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">How It Works</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-[#3b9b9f] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Input Data</h3>
                    <p class="text-sm text-gray-600">Masukkan data kebun dan batch produksi</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-[#3b9b9f] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Validasi</h3>
                    <p class="text-sm text-gray-600">Sistem validasi otomatis dengan AI</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-[#3b9b9f] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">QR Code</h3>
                    <p class="text-sm text-gray-600">Generate QR code untuk traceability</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-[#3b9b9f] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Buyer Scan</h3>
                    <p class="text-sm text-gray-600">Buyer dapat scan dan verifikasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Logos -->
    <section id="partners" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Partner Logos</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center">
                <div class="flex items-center justify-center p-6 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-[#f97316]">BPDP</span>
                </div>
                <div class="flex items-center justify-center p-6 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-[#2d6b30]">GAPKI</span>
                </div>
                <div class="flex items-center justify-center p-6 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-gray-900">BEA CUKAI</span>
                </div>
                <div class="flex items-center justify-center p-6 bg-gray-50 rounded-lg">
                    <span class="text-2xl font-bold text-[#3b9b9f]">+ tea CURIII</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#1e4620] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="mb-4">
                        <x-logo class="[&_span]:text-white" />
                    </div>
                    <p class="text-sm opacity-90">Platform digital untuk verifikasi dan traceability ekspor sawit Indonesia.</p>
                </div>

                <div>
                    <h3 class="font-semibold mb-4">Contact</h3>
                    <div class="space-y-2 text-sm opacity-90">
                        <p>Email: support@palmtrace.com</p>
                        <p>Phone: +62 xxx xxxx xxxx</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold mb-4">Social Media</h3>
                    <div class="space-y-2 text-sm opacity-90">
                        <p>Follow us on social media</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-white border-opacity-20 mt-8 pt-8 text-center text-sm opacity-75">
                <p>© 2024 PalmTrace. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
