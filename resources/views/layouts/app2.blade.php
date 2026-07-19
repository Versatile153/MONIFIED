<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 3px;
        }
        /* Sidebar */
        .sidebar {
            transition: transform 0.3s ease;
        }
        .sidebar.hidden {
            transform: translateX(-100%);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    <!-- Sidebar -->
    <section class="sidebar fixed top-0 left-0 w-64 h-full bg-white shadow-md p-4 transition-transform md:block hidden">
        <a href="/home" class="flex items-center mb-6 text-xl font-bold text-blue-600">
            <i class='bx bxs-smile mr-2'></i> {{ Auth::user()->name }}
        </a>
        <ul class="space-y-2">
            <li><a href="/home" class="flex items-center p-2 text-gray-700 bg-blue-100 rounded hover:bg-blue-200"><i class='bx bxs-dashboard mr-2'></i> Dashboard</a></li>
            <li><a href="/mydeposits" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-inbox mr-2'></i> My Deposit</a></li>
            <li><a href="/products" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-box mr-2'></i> Products</a></li>
            <li><a href="/instapadi/profile" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-user mr-2'></i> Profile</a></li>
            <li><a href="/affiliates" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-group mr-2'></i> Affiliates</a></li>
            <li><a href="/charts" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-chart mr-2'></i> Sales Charts</a></li>
            <li><a href="/tables" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bx-table mr-2'></i> Tables</a></li>
            <li><a href="/deposit" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-notepad mr-2'></i> Deposit Form</a></li>
            <li><a href="/withdraw" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-notepad mr-2'></i> Withdrawal Form</a></li>
            <li><a href="/products/create" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded"><i class='bx bxs-notepad mr-2'></i> Product Form</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="flex items-center">
                    @csrf
                    <button type="submit" class="flex items-center p-2 text-gray-700 hover:bg-blue-100 rounded w-full"><i class='bx bxs-log-out-circle mr-2'></i> Logout</button>
                </form>
            </li>
        </ul>
        <div class="mt-6 p-4 bg-gray-100 rounded-lg text-center">
            <a href="#" class="block bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Upgrade</a>
            <p class="text-sm text-gray-600 mt-2">Become a <span class="font-bold">PRO</span> member</p>
        </div>
    </section>

    <!-- Navbar -->
    <section id="content" class="md:ml-64 transition-all">
        <nav class="bg-white shadow-md p-4 flex items-center justify-between sticky top-0 z-50">
            <button class="text-blue-600 md:hidden" id="toggleSidebar">
                <i class='bx bx-menu text-xl'></i>
            </button>
            <div class="flex-1 max-w-md mx-4">
                <div class="relative">
                    <input type="text" placeholder="Search..." class="w-full bg-gray-100 rounded-md py-2 pl-4 pr-10 focus:ring-2 focus:ring-blue-500 outline-none">
                    <i class='bx bx-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500'></i>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="relative text-gray-700">
                    <i class='bx bxs-bell text-lg'></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">5</span>
                </a>
                <a href="#" class="relative text-gray-700">
                    <i class='bx bxs-message-square-dots text-lg'></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">8</span>
                </a>
                <div class="relative">
                    <img src="{{ $imageExists ? asset('storage/' . $profile->image) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                         alt="Profile Image" class="w-8 h-8 rounded-full cursor-pointer"
                         onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png';">
                    <div class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg hidden profile-dropdown">
                        <a href="/instapadi/profile" class="block px-4 py-2 text-gray-700 hover:bg-gray-100"><i class='bx bxs-user-circle mr-2'></i> Profile</a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100"><i class='bx bxs-cog mr-2'></i> Settings</a>
                        <form action="{{ route('logout') }}" method="POST" class="block px-4 py-2">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:bg-gray-100 w-full text-left"><i class='bx bxs-log-out-circle mr-2'></i> Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="p-6">
            <h1 class="text-2xl font-semibold text-gray-800 mb-2">Dashboard</h1>
            <ul class="flex space-x-2 text-sm text-gray-600">
                <li><a href="/" class="text-blue-600 hover:underline">Home</a></li>
                <li>/</li>
                <li>Dashboard</li>
            </ul>
            @yield('content')
        </main>
    </section>

    <!-- Scripts -->
    <script>
        // Sidebar Toggle
        document.getElementById('toggleSidebar').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('hidden');
        });

        // Profile Dropdown
        const profileImg = document.querySelector('nav .profile img');
        const profileDropdown = document.querySelector('.profile-dropdown');
        profileImg.addEventListener('click', () => {
            profileDropdown.classList.toggle('hidden');
        });

        // Close Dropdown on Outside Click
        window.addEventListener('click', (e) => {
            if (!profileImg.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>