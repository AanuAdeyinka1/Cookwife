<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CookWife | Smart Meal Planning & Ingredient Management</title>
    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Use Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        /* Custom Colors based on UI visuals */
        .color-primary { color: #E55959; } /* Coral Red */
        .bg-primary { background-color: #E55959; }
        .hover\:bg-primary-dark:hover { background-color: #d44d4d; }

        .color-secondary { color: #59C99A; } /* Fresh Green */
        .bg-secondary { background-color: #59C99A; }
        .border-secondary { border-color: #59C99A; }

        .bg-cream-light { background-color: #F7F4EF; } /* Soft Background */
        .font-inter { font-family: 'Inter', sans-serif; }

        /* Custom image placeholder styling inspired by UI mockup */
        .app-mockup {
            transform: rotateY(10deg);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            transition: transform 0.3s ease-in-out;
        }
        .app-mockup:hover {
            transform: rotateY(0deg);
        }
    </style>
</head>
<body class="font-inter bg-cream-light text-gray-800">

    <!-- Header / Navigation Bar -->
    <header class="sticky top-0 z-50 bg-white shadow-md">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <!-- Logo/Branding -->
            <a href="#" class="flex items-center space-x-2">
                <!-- Simple SVG Chef Hat Icon (Favicon concept) -->
                <svg class="w-8 h-8 color-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v4m0 0h-4m4 0h4m-4-8c0-2.76-2.24-5-5-5s-5 2.24-5 5h10zM12 14V9a5 5 0 0110 0v5h-2.5m-15 0H2v-5a5 5 0 0110 0v5z"></path>
                </svg>
                <span class="text-2xl font-bold text-gray-900">CookWife</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex space-x-8">
                <a href="#features" class="text-gray-600 hover:color-primary transition duration-150">Features</a>
                <a href="#testimonials" class="text-gray-600 hover:color-primary transition duration-150">Reviews</a>
                <a href="#download" class="text-gray-600 hover:color-primary transition duration-150">Download</a>
            </nav>

            <!-- Auth Buttons -->
           @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                                class="text-gray-600 hover:color-primary transition duration-150"                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="text-gray-600 hover:color-primary transition duration-150"                        >
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
            <!-- Mobile Menu Button (Hidden for brevity, but structure is here) -->
            <button class="md:hidden">
                <!-- Hamburger Icon -->
            </button>
        </div>
    </header>
 

    <!-- Hero Section -->
    <section class="py-16 md:py-24 bg-cream-light bg-[url('/food2.jpg')] bg-cover  h-screen">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Text Content -->
                <div class="order-2 md:order-1">
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-secondary text-white uppercase tracking-wider">
                        Think Less Cook More
                    </span>
                    <h1 class="mt-4 text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight text-gray-100">
                        Smart Meal Planning <span class="color-primary">Based On What You Have.</span>
                    </h1>
                    <p class="mt-6 text-xl text-gray-100 max-w-lg ">
                        CookWife uses your current cupboard inventory to instantly generate delicious, full meal plans up to a month ahead. Minimize waste, maximize flavor.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-4">
                        <a href="#download" class="w-full sm:w-auto px-8 py-3 text-lg font-bold text-white bg-primary hover:bg-primary-dark rounded-full transition duration-300 shadow-xl shadow-primary/40 text-center">
                            Start Cooking Smarter
                        </a>
                        <a href="#features" class="w-full sm:w-auto px-8 py-3 text-lg font-medium color-primary bg-white border border-primary hover:bg-gray-50 rounded-full transition duration-300 shadow-md text-center">
                            Learn More
                        </a>
                    </div>
                </div>

                {{-- <div class="order-1 md:order-2 flex justify-center p-6">
                    <!-- Placeholder for the Cupboard UI image -->
                    <img src="food1.jpg"
                         alt="CookWife Cupboard App Screen Mockup"
                         class="w-full max-w-sm rounded-3xl app-mockup ring-8 ring-white transform rotate-3 scale-105"
                         style="box-shadow: 0 10px 40px rgba(229, 89, 89, 0.4);">
                </div> --}}
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 md:py-32 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-4">How CookWife Works</h2>
            <p class="text-xl text-gray-500 mb-16 max-w-3xl mx-auto">
                Three simple steps to revolutionize the way you manage your kitchen and plan your family meals.
            </p>

            <div class="grid gap-10 md:grid-cols-3">
                <!-- Feature 1: Cupboard Management -->
                <a href="{{ route('cupboard.index') }}" class="p-8 rounded-3xl shadow-xl hover:shadow-2xl transition duration-300 bg-cream-light border border-gray-100 ">
                    <div class="w-16 h-16 mx-auto bg-primary/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 color-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6m-6 0h.01"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">1. Stock Your Cupboard</h3>
                    <p class="text-gray-600">
                        Quickly add ingredients, quantities, and optional expiration dates. CookWife keeps track of what you have so you never buy duplicates.
                    </p>
                </a>

                <!-- Feature 2: Smart Planning -->
                <a href="#" class="p-8 rounded-3xl shadow-xl hover:shadow-2xl transition duration-300 bg-cream-light border border-gray-100">
                    <div class="w-16 h-16 mx-auto bg-secondary/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 color-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h.01M9 11h.01M16 11h.01M19 8H5a2 2 0 00-2 2v7a2 2 0 002 2h14a2 2 0 002-2v-7a2 2 0 00-2-2z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">2. Auto-Generate Plans</h3>
                    <p class="text-gray-600">
                        Generate a 7, 14, or 30-day meal plan prioritizing ingredients that are about to expire and ensuring maximum recipe variety.
                    </p>
                </a>

                <!-- Feature 3: Automated Shopping -->
                <a href ="#" class="p-8 rounded-3xl shadow-xl hover:shadow-2xl transition duration-300 bg-cream-light border border-gray-100">
                    <div class="w-16 h-16 mx-auto bg-primary/20 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 color-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">3. List & Shop Smart</h3>
                    <p class="text-gray-600">
                        The app automatically generates a shopping list with only the items you are missing for your planned meals. No more guesswork!
                    </p>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials/Social Proof -->
    <section id="testimonials" class="py-20 bg-cream-light">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-12">What Our Moms Are Saying</h2>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class=" p-6 rounded-xl shadow-lg backdrop-blur-md bg-white/20">
                    <p class="italic text-gray-700 mb-4">"CookWife saved me about #10,000 a month just by ensuring I use up everything in my fridge. The meal plans are surprisingly good!"</p>
                    <p class="font-semibold color-primary">— Modupe Farinde., Busy Parent</p>
                </div>
                <!-- Testimonial 2 -->
                <div class=" p-6 rounded-xl shadow-lg b backdrop-blur-md bg-white/20">
                    <p class="italic text-gray-700 mb-4">"The Auto-Plan feature is a game-changer. I used to stare at my cupboard aimlessly; now, dinner is solved instantly."</p>
                    <p class="font-semibold color-secondary">— Aanu Adeyinka., Busy Parent</p>
                </div>
                <!-- Testimonial 3 -->
                <div class=" p-6 rounded-xl shadow-lg  backdrop-blur-md bg-white/20">
                    <p class="italic text-gray-700 mb-4">"I love how it prioritizes expiring items. We've completely eliminated food waste since downloading CookWife."</p>
                    <p class="font-semibold color-primary">— Sarah Adeleke., Eco-Conscious</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final Call to Action -->
    <section id="download" class="py-20 bg-pink-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-black mb-4">Ready to Reclaim Your Kitchen?</h2>
            <p class="text-xl text-primary-dark/80 mb-8 max-w-2xl mx-auto">
                Join thousands of smart cooks who are saving money, time, and reducing food waste every day.
            </p>
            <a href="#" class="inline-block px-10 py-4 text-xl font-bold text-primary bg-white hover:bg-gray-100 rounded-full transition duration-300 shadow-2xl shadow-black/30">
                Get Started for Free Today
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-10">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div>
                <h4 class="text-xl font-bold mb-4">CookWife</h4>
                <p class="text-sm text-gray-400">Your Smart Kitchen Assistant.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4 color-secondary">Product</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#features" class="hover:text-white text-gray-400">Features</a></li>
                    <li><a href="#" class="hover:text-white text-gray-400">Meal Planner</a></li>
                    <li><a href="#" class="hover:text-white text-gray-400">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4 color-secondary">Company</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white text-gray-400">About Us</a></li>
                    <li><a href="#" class="hover:text-white text-gray-400">Careers</a></li>
                    <li><a href="#" class="hover:text-white text-gray-400">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4 color-secondary">Legal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white text-gray-400">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white text-gray-400">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-6 border-t border-gray-700 text-center text-sm text-gray-500">
            &copy; 2025 CookWife. All rights reserved.
        </div>
    </footer>

</body>
</html>
