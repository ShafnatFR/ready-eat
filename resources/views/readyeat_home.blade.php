<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ReadyEat - Solusi Makan Praktis</title>

    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F9FAFB;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* HERO ORANYE */
        #hero-section {
            background: #F37335;
            padding-top: 5rem;
            padding-bottom: 6rem;
            position: relative;
            overflow: hidden;
            z-index: 20;
            border-bottom-right-radius: 200px;
        }
    </style>

    <!-- Warna Kustom -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-blue': '#1F4788',
                        'accent-orange': '#F37335',
                        'accent-orange-hover': '#D95E26',
                        'primary-dark': '#1A1A1A',
                    },
                },
            },
        };
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="text-gray-800">

    <!-- HEADER PUTIH -->
    <header class="bg-white fixed top-0 left-0 w-full z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="logo-ngolab.png" alt="ReadyEat Logo"
                    onerror="this.onerror=null;this.src='https://placehold.co/64x64/F37335/FFFFFF?text=RE';"
                    class="w-16 h-16 rounded-full hover:scale-110 transition-transform duration-300" />
                <span class="text-2xl font-bold text-primary-blue">ReadyEat</span>
            </div>

            <ul class="hidden md:flex space-x-8 font-medium text-primary-blue">
                <li><a href="#" class="hover:text-accent-orange transition duration-300">Home</a></li>
                <li><a href="#" class="hover:text-accent-orange transition duration-300">Menu</a></li>
                <li><a href="#" class="hover:text-accent-orange transition duration-300">Promo</a></li>
                <li><a href="#" class="hover:text-accent-orange transition duration-300">Contact</a></li>
            </ul>

            <a href="#"
                class="hidden md:inline-block bg-accent-orange text-white px-5 py-2 rounded-full font-semibold hover:bg-accent-orange-hover hover:scale-110 transition duration-300 shadow-lg">
                Contact Us
            </a>
        </div>
    </header>

    <!-- SPASI UNTUK FIXED HEADER -->
    <div class="pt-24"></div>

    <!-- HERO SECTION ORANYE -->
    <section id="hero-section" class="text-white relative overflow-hidden">
        <div
            class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between px-6 md:px-12 relative z-20">
            <!-- Kiri -->
            <div class="md:w-1/2 space-y-6">
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
                    <span class="block text-white">Lezat</span>
                    <span class="block text-white">Setiap</span>
                    <span class="block text-white">SUAPAN</span>
                </h1>
                <p class="text-gray-100 text-lg max-w-sm pt-4 pb-2">
                    Nikmati sajian lezat setiap saat. ReadyEat hadir dengan menu terbaik dan harga bersahabat.
                </p>
                <p class="text-5xl font-extrabold text-white pt-4">Rp 59.000</p>
                <a href="#"
                    class="inline-block bg-white text-accent-orange px-8 py-3 rounded-full font-semibold text-lg shadow-xl hover:bg-gray-100 hover:scale-105 transition duration-300 transform">
                    Pesan Sekarang
                </a>
            </div>

            <!-- Kanan -->
            <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center md:justify-end relative z-20">
                <img src="https://cdn.pixabay.com/photo/2017/05/23/22/45/salmon-2338029_1280.jpg" alt="Grilled Fish"
                    class="w-full max-w-md h-auto object-cover rounded-full shadow-2xl border-4 border-white transform hover:scale-[1.05] transition duration-500"
                    onerror="this.onerror=null;this.src='https://placehold.co/500x500/F9FAFB/F37335?text=Makanan+Spesial';" />
            </div>
        </div>
    </section>

    <!-- SECTION PILIHAN UTAMA -->
    <section class="py-16 bg-gray-50 relative z-10 -mt-12">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <h2 class="text-3xl font-bold text-center mb-10 text-primary-dark">Pilihan Utama ReadyEat</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <a href="#"
                    class="block group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2017/03/17/14/08/kerala-2152643_1280.jpg"
                        alt="Daily Katering"
                        class="w-full h-64 object-cover object-center transition duration-500 group-hover:scale-110" />
                    <div
                        class="absolute inset-0 bg-primary-dark bg-opacity-40 flex items-end p-6 group-hover:bg-opacity-50">
                        <h3 class="text-2xl font-bold text-white leading-tight">Daily Katering</h3>
                    </div>
                </a>

                <!-- Card 2 -->
                <a href="#"
                    class="block group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/06/15/19/09/food-1459693_1280.jpg" alt="Ready Meals"
                        class="w-full h-64 object-cover object-center transition duration-500 group-hover:scale-110" />
                    <div
                        class="absolute inset-0 bg-primary-dark bg-opacity-40 flex items-end p-6 group-hover:bg-opacity-50">
                        <h3 class="text-2xl font-bold text-white leading-tight">Ready Meals</h3>
                    </div>
                </a>

                <!-- Card 3 -->
                <a href="#"
                    class="block group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/09/21/04/18/food-1684992_1280.jpg" alt="Take Away"
                        class="w-full h-64 object-cover object-center transition duration-500 group-hover:scale-110" />
                    <div
                        class="absolute inset-0 bg-primary-dark bg-opacity-40 flex items-end p-6 group-hover:bg-opacity-50">
                        <h3 class="text-2xl font-bold text-white leading-tight">Take Away</h3>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- MENU POPULER (Baru Ditambahkan) -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            <h2 class="text-3xl font-bold text-center mb-12 text-primary-dark">Menu Populer</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/hamburger-1238246_1280.jpg"
                        class="w-full h-56 object-cover" alt="Burger Special">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Burger Special</h3>
                        <p class="text-gray-600 mb-3">Roti lembut dengan daging premium dan saus rahasia ReadyEat.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 45.000</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2015/04/08/13/13/food-712665_1280.jpg"
                        class="w-full h-56 object-cover" alt="Pasta Carbonara">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Pasta Carbonara</h3>
                        <p class="text-gray-600 mb-3">Krim lembut berpadu dengan keju parmesan yang gurih.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 39.000</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/salad-1238247_1280.jpg"
                        class="w-full h-56 object-cover" alt="Healthy Salad">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Healthy Salad</h3>
                        <p class="text-gray-600 mb-3">Sayur segar dengan dressing lemon oil rendah kalori.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 29.000</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/sushi-1238249_1280.jpg"
                        class="w-full h-56 object-cover" alt="Sushi Roll">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Sushi Roll</h3>
                        <p class="text-gray-600 mb-3">Sajian Jepang segar dengan nasi, ikan, dan saus spesial.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 55.000</p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/chicken-1238250_1280.jpg"
                        class="w-full h-56 object-cover" alt="Ayam Bakar Madu">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Ayam Bakar Madu</h3>
                        <p class="text-gray-600 mb-3">Ayam empuk dengan saus madu pedas manis khas ReadyEat.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 42.000</p>
                    </div>
                </div>

                <!-- Card 6 -->
                <div
                    class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-2">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/19/02/ramen-1238251_1280.jpg"
                        class="w-full h-56 object-cover" alt="Ramen Spesial">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-primary-blue mb-2">Ramen Spesial</h3>
                        <p class="text-gray-600 mb-3">Mie kenyal dengan kuah gurih dan topping lengkap.</p>
                        <p class="text-accent-orange font-bold text-lg">Rp 48.000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-primary-dark text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-6 md:px-12 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center space-x-3 mb-4 group">
                    <img src="logo-ngolab.png" alt="Logo ReadyEat"
                        onerror="this.onerror=null;this.src='https://placehold.co/96x96/F37335/1F4788?text=RE';"
                        class="w-24 h-24 rounded-full group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500 ease-in-out" />
                    <span
                        class="text-3xl font-extrabold text-white group-hover:text-accent-orange transition-colors duration-300">ReadyEat</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Solusi makan cepat, sehat, dan praktis.<br />Pesan kapan saja, di mana saja.
                </p>
            </div>

            <div>
                <h3 class="text-white text-lg font-semibold mb-4">Company</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="hover:text-accent-orange text-sm">About Us</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Careers</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Blog</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white text-lg font-semibold mb-4">Products & Services</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="hover:text-accent-orange text-sm">Pricing</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Full Menu</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Catering Service</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white text-lg font-semibold mb-4">Support</h3>
                <ul class="space-y-3 mb-6">
                    <li><a href="#" class="hover:text-accent-orange text-sm">Contact Us</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Help Center</a></li>
                    <li><a href="#" class="hover:text-accent-orange text-sm">Terms & Privacy</a></li>
                </ul>
                <div class="flex space-x-5 text-gray-400 pt-4 border-t border-gray-700">
                    <a href="https://wa.me/628123456789" target="_blank" class="hover:text-green-500"><i
                            class="fa-brands fa-whatsapp fa-xl"></i></a>
                    <a href="https://instagram.com" target="_blank" class="hover:text-pink-500"><i
                            class="fa-brands fa-instagram fa-xl"></i></a>
                    <a href="https://twitter.com" target="_blank" class="hover:text-accent-orange"><i
                            class="fa-brands fa-x-twitter fa-xl"></i></a>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-8 border-t border-gray-800 text-center">
            <p class="text-gray-500 text-sm">© 2024 ReadyEat. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
