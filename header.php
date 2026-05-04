<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
    <link rel="stylesheet" href="assets/whatsapp.css">
<!-- Top Navigation -->
    <section class="bg-green-600 text-white">
        <div class="container mx-auto px-4 py-3 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex flex-col sm:flex-row items-center sm:space-x-4 text-sm">
                <div class="flex items-center mb-2 sm:mb-0">
                    <!-- Phone icon (Lucide style) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="mr-1">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                        </path>
                    </svg>
                    <a href="tel:+256776483063" class="hover:text-gray-200 transition-colors duration-300">Need help?
                        Call Us Now: +256776483063</a>
                </div>
                <span class="sm:mx-2 hidden sm:inline">|</span>
                <span class="mb-2 sm:mb-0">+256776483063</span>
                <span class="sm:mx-2 hidden sm:inline">|</span>
                <div class="flex items-center">
                    <!-- Mail icon (Lucide style) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="mr-1">
                        <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <a href="mailto:info@fiass.ug"
                        class="hover:text-gray-200 transition-colors duration-300">info@fiass.ug</a>
                </div>
            </div>
            <div class="flex space-x-3">
                <!-- Facebook -->
                <a href="https://www.facebook.com/share/19E554fsVo/" target="_blank" rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">Facebook</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                    </svg>
                </a>
                <!-- Twitter -->
                <a href="https://x.com/FIASS_Gomba1" target="_blank" rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">Twitter</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z">
                        </path>
                    </svg>
                </a>
                <!-- TikTok -->
                <a href="https://www.tiktok.com/@FIASS_Gombaco" target="_blank" rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">TikTok</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="currentColor" stroke="none">
                        <path
                            d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3V0Z">
                        </path>
                    </svg>
                </a>
                <!-- LinkedIn -->
                <a href="https://www.linkedin.com/company/FIASS_Gombaco" target="_blank"
                    rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">LinkedIn</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                        <rect width="4" height="12" x="2" y="9"></rect>
                        <circle cx="4" cy="4" r="2"></circle>
                    </svg>
                </a>
                <!-- YouTube -->
                <a href="https://www.youtube.com/@FIASS_Gombaco" target="_blank" rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">YouTube</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17">
                        </path>
                        <path d="m10 15 5-3-5-3z"></path>
                    </svg>
                </a>
                <!-- Instagram -->
                <a href="https://www.instagram.com/FIASS_Gomba?utm_source=qr&amp;igsh=NXpzaWU0Z2s1dGt5" target="_blank"
                    rel="noopener noreferrer"
                    class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors duration-300">
                    <span class="sr-only">Instagram</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50 border-b border-gray-200">
        <nav class="bg-white px-4 lg:px-6 py-3">
            <div class="flex items-center justify-between mx-auto max-w-screen-2xl relative">
                <!-- Logo and Text Container -->
                <a href="home.php" class="flex items-center shrink-0 z-50">
                    <img src="assets/fiass-logo.png" class="mr-3 h-12 sm:h-14"
                        alt="Farmers Information and Advisory Support System Logo">
                    <div class="flex flex-col">
                        <span class="text-lg font-bold whitespace-nowrap text-green-600">Farmers Information and
                            Advisory Support System</span>
                        <span class="text-sm font-medium text-gray-600">Your Trusted Agricultural Information & Advisory Platform</span>
                    </div>
                </a>
                <!-- Mobile Menu Toggle -->
                <div class="flex items-center lg:order-2 space-x-2 z-50">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- User Dropdown -->
                        <button id="userDropdownButton" data-dropdown-toggle="userDropdown" class="flex items-center text-sm font-medium text-gray-900 rounded-full hover:text-green-600 md:mr-0 focus:ring-4 focus:ring-gray-100 transition-all duration-300" type="button">
                            <span class="sr-only">Open user menu</span>
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold mr-2">
                                <?= strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                            </div>
                            <span class="hidden sm:inline"><?= explode(' ', $_SESSION['user_name'])[0]; ?></span>
                            <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"></path></svg>
                        </button>
                        <!-- Dropdown menu -->
                        <div id="userDropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-xl w-44 border border-gray-100">
                            <div class="px-4 py-3 text-sm text-gray-900">
                                <div class="font-medium truncate"><?= $_SESSION['user_email']; ?></div>
                            </div>
                            <ul class="py-2 text-sm text-gray-700" aria-labelledby="userDropdownButton">
                                <?php if($_SESSION['user_role'] === 'admin'): ?>
                                    <li><a href="dashboard.php" class="block px-4 py-2 hover:bg-green-50 hover:text-green-700">Admin Dashboard</a></li>
                                <?php endif; ?>
                            </ul>
                            <div class="py-2">
                                <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <button data-modal-target="login-modal" data-modal-toggle="login-modal" class="text-gray-700 hover:bg-gray-100 font-medium rounded-lg text-sm px-4 py-2 transition-all duration-300">Login</button>
                        <button data-modal-target="signup-modal" data-modal-toggle="signup-modal" class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 transition-all duration-300 shadow-sm hover:shadow-md">Register</button>
                    <?php endif; ?>
                    <button id="mobile-menu-toggle" type="button"
                        class="inline-flex items-center p-2 text-sm text-gray-600 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-green-600"
                        aria-controls="mobile-menu-2" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="close-icon" class="hidden w-6 h-6" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>
                <!-- Mobile Menu -->
                <div class="absolute top-full left-0 w-full bg-white lg:static lg:bg-transparent lg:flex lg:w-auto lg:order-1 hidden lg:flex"
                    id="mobile-menu-2">
                    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                    <ul
                        class="flex flex-col mt-4 font-medium text-base lg:flex-row lg:space-x-6 lg:mt-0 w-full lg:w-auto">
                        <li>
                            <a href="home.php"
                                class="block py-2 px-2 <?= $current_page == 'home.php' ? 'text-green-700 font-bold' : 'text-gray-700' ?> hover:bg-gray-100 lg:hover:bg-transparent lg:hover:text-green-700 relative group transition-colors duration-300">
                                Home
                                <span
                                    class="absolute -bottom-1 left-0 w-full h-0.5 bg-green-600 transform <?= $current_page == 'home.php' ? 'scale-x-100' : 'scale-x-0' ?> group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                            </a>
                        </li>
                        <li>
                            <a href="about.php"
                                class="block py-2 px-2 <?= $current_page == 'about.php' ? 'text-green-700 font-bold' : 'text-gray-700' ?> hover:bg-gray-100 lg:hover:bg-transparent lg:hover:text-green-700 relative group transition-colors duration-300">
                                About
                                <span
                                    class="absolute -bottom-1 left-0 w-full h-0.5 bg-green-600 transform <?= $current_page == 'about.php' ? 'scale-x-100' : 'scale-x-0' ?> group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                            </a>
                        </li>
                    
                        <li>
                            <a href="contact.php"
                                class="block py-2 px-2 <?= $current_page == 'contact.php' ? 'text-green-700 font-bold' : 'text-gray-700' ?> hover:bg-gray-100 lg:hover:bg-transparent lg:hover:text-green-700 relative group transition-colors duration-300">
                                Contact Us
                                <span
                                    class="absolute -bottom-1 left-0 w-full h-0.5 bg-green-600 transform <?= $current_page == 'contact.php' ? 'scale-x-100' : 'scale-x-0' ?> group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                            </a>
                        </li>

                        <!-- Dashboard Link -->
                        <li>
                            <a href="dashboard.php"
                                class="block py-2 px-2 <?= $current_page == 'dashboard.php' ? 'text-green-700 font-bold' : 'text-gray-700' ?> hover:bg-gray-100 lg:hover:bg-transparent lg:hover:text-green-700 relative group transition-colors duration-300">
                                Dashboard
                                <span
                                    class="absolute -bottom-1 left-0 w-full h-0.5 bg-green-600 transform <?= $current_page == 'dashboard.php' ? 'scale-x-100' : 'scale-x-0' ?> group-hover:scale-x-100 transition-transform duration-300 origin-left"></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

<!-- Login Modal -->
<div id="login-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-100 rounded-t">
                <h3 class="text-xl font-bold text-gray-800 font-heading">
                    Login to FIASS
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="login-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <form class="space-y-4" action="auth_login.php" method="POST">
                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Your email</label>
                        <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5 transition-all duration-300" placeholder="name@company.com" required>
                    </div>
                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Your password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5 transition-all duration-300" required>
                    </div>
                    <div class="flex justify-between">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="remember" type="checkbox" value="" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-green-300" required>
                            </div>
                            <label for="remember" class="ms-2 text-sm font-medium text-gray-600">Remember me</label>
                        </div>
                        <a href="#" class="text-sm text-green-600 hover:underline">Forgot Password?</a>
                    </div>
                    <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-bold rounded-xl text-sm px-5 py-3 text-center transition-all duration-300 shadow-lg hover:shadow-xl">Login to your account</button>
                    <div class="text-sm font-medium text-gray-500 text-center">
                        Not registered? <button type="button" data-modal-toggle="signup-modal" data-modal-hide="login-modal" class="text-green-600 hover:underline">Create account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> 

<!-- Signup Modal -->
<div id="signup-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full mt-2">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-2xl shadow-2xl border border-gray-100">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-gray-100 rounded-t">
                <h3 class="text-xl font-bold text-gray-800 font-heading">
                    Join FIASS Community
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="signup-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-4 md:p-5">
                <form class="space-y-4" action="auth_register.php" method="POST">
                    <div>
                        <label for="fullname" class="block mb-2 text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5 transition-all duration-300" placeholder="John Doe" required>
                    </div>
                    <div>
                        <label for="reg-email" class="block mb-2 text-sm font-medium text-gray-700">Your email</label>
                        <input type="email" name="email" id="reg-email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5 transition-all duration-300" placeholder="name@company.com" required>
                    </div>
                    <div>
                        <label for="reg-password" class="block mb-2 text-sm font-medium text-gray-700">Your password</label>
                        <input type="password" name="password" id="reg-password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5 transition-all duration-300" required>
                    </div>
                    <div>
                        <label for="role" class="block mb-2 text-sm font-medium text-gray-700">Role (For Testing)</label>
                        <select name="role" id="role" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-green-600 focus:border-green-600 block w-full p-2.5">
                            <option value="user">Farmer (User)</option>
                            <option value="admin">System Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-bold rounded-xl text-sm px-5 py-3 text-center transition-all duration-300 shadow-lg hover:shadow-xl">Create Account</button>
                    <div class="text-sm font-medium text-gray-500 text-center">
                        Already have an account? <button type="button" data-modal-toggle="login-modal" data-modal-hide="signup-modal" class="text-green-600 hover:underline">Login here</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile menu toggle
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu-2');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');

            mobileMenuToggle.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
                menuIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        });
    </script>
