<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    <!-- Link ke file CSS dashboard -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    @yield('styles')
</head>

<body>
    <!-- Sidebar -->
    <nav id="sidebar">
        <ul>
            <li class="title-sidebar">
                <div class="logo">
                    <img src="{{ asset('images/LogoBaruSimgang.png') }}" alt="Logo">
                    <span class="logo-text">SIMGANG</span>
                </div>
                <button id="toggle-btn" onclick="toggleSidebar()">
                <button id="toggle-btn" onclick="toggleSidebar()">
                    <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                        <path d="M120-240v-80h720v80H120Zm0-240v-80h720v80H120Zm0-240v-80h720v80H120Z"/>
                    </svg>
                    <svg id="close-icon" style="display: none;" xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                        <path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/>
                    </svg>
                </button>

            </li>

            <!-- Checking user role -->
            @if (Auth::check() && Auth::user()->role == 'siswa')
                <!-- Sidebar for 'siswa' -->
                <li class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('siswa.dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                            <path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <!-- New Siswa submenu with Profil and Nilai -->
                <li class="{{ in_array(request()->route()->getName(), ['siswa.profil', 'siswa.nilai']) ? 'active' : '' }}">
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                            <path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z" />
                        </svg>
                        <span>Siswa</span>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor" class="dropdown-icon">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                        <li class="{{ request()->routeIs('siswa.profil') ? 'active' : '' }}">
                            <a href="{{ route('siswa.profil') }}">
                                <i class="fas fa-user"></i>
                                <span>Profil</span>
                            </a>
                        </li>
                        <li class="{{ request()->route()->getName() == 'siswa.nilai' ? 'active' : '' }}">
                            <a href="{{ route('siswa.nilai') }}"> <i class="fas fa-chart-line"></i>
                                <span>Nilai</span>
                            </a>
                        </li>
                    </ul>A
                </li>
                
            @elseif(Auth::check() && Auth::user()->role == 'mentor')
                <!-- Sidebar for 'mentor' -->
                <li class="{{ request()->routeIs('mentor.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('mentor.dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                            <path d="M520-640v-160q0-17 11.5-28.5T560-840h240q17 0 28.5 11.5T840-800v160q0 17-11.5 28.5T800-600H560q-17 0-28.5-11.5T520-640ZM120-480v-320q0-17 11.5-28.5T160-840h240q17 0 28.5 11.5T440-800v320q0 17-11.5 28.5T400-440H160q-17 0-28.5-11.5T120-480Zm400 320v-320q0-17 11.5-28.5T560-520h240q17 0 28.5 11.5T840-480v320q0 17-11.5 28.5T800-120H560q-17 0-28.5-11.5T520-160Zm-400 0v-160q0-17 11.5-28.5T160-360h240q17 0 28.5 11.5T440-320v160q0 17-11.5 28.5T400-120H160q-17 0-28.5-11.5T120-160Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="{{ in_array(request()->route()->getName(), ['mentor.index', 'user.index', 'penilaian.index', 'mentor.attendance.index' ]) ? 'active' : '' }}">
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                            <path d="M160-160q-33 0-56.5-23.5T80-240v-480q0-33 23.5-56.5T160-800h207q16 0 30.5 6t25.5 17l57 57h320q33 0 56.5 23.5T880-640v400q0 33-23.5 56.5T800-160H160Zm0-80h640v-400H447l-80-80H160v480Zm400-160v-40q0-17 11.5-28.5T600-320q17 0 28.5-11.5T640-360v-40h40q17 0 28.5-11.5T720-440q0-17-11.5-28.5T680-480h-40v-40q0-17-11.5-28.5T600-560q-17 0-28.5 11.5T560-520v40h-40q-17 0-28.5 11.5T480-440q0 17 11.5 28.5T520-400h40Z" />
                        </svg>
                        <span>Create</span>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor" class="dropdown-icon">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                        <li class="{{ request()->routeIs('mentor.index') ? 'active' : '' }}">
                            <a href="{{ route('mentor.index') }}">
                                <i class="fas fa-user-graduate"></i>
                                <span>Siswa</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('mentor.izin') ? 'active' : '' }}">
                            <a href="{{ route('mentor.izin') }}">
                                <i class="fas fa-user-clock"></i>
                                <span>Izin</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('user.index') ? 'active' : '' }}">
                            <a href="{{ route('user.index') }}">
                                <i class="fas fa-users"></i>
                                <span>Pengguna</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('penilaian.index') ? 'active' : '' }}">
                            <a href="{{ route('penilaian.index') }}">
                            <i class="fa-solid fa-chart-column"></i>
                                <span>Penilaian</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('mentor.attendance.index') ? 'active' : '' }}">
                            <a href="{{ route('mentor.attendance.index') }}">
                            <i class="fa-solid fa-calendar-check"></i>
                                <span>Absensi</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            <!-- User Authentication Links -->
            @guest
                <li>
                    <a href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                </li>
            @else
                <li>
                    <button onclick="toggleSubMenu(this)" class="dropdown-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor">
                            <path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Zm80-80h480v-32q0-11-5.5-20T700-306q-54-27-109-40.5T480-360q-56 0-111 13.5T260-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T560-640q0-33-23.5-56.5T480-720q-33 0-56.5 23.5T400-640q0 33 23.5 56.5T480-560Zm0-80Zm0 400Z" />
                        </svg>
                        <span>{{ Auth::user()->username }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24" fill="currentColor" class="dropdown-icon">
                            <path d="M480-361q-8 0-15-2.5t-13-8.5L268-556q-11-11-11-28t11-28q11-11 28-11t28 11l156 156 156-156q11-11 28-11t28 11q11 11 11 28t-11 28L508-372q-6 6-13 8.5t-15 2.5Z" />
                        </svg>
                    </button>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            @endguest
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="content">
        @yield('content')
    </main>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const menuIcon = document.getElementById('menu-icon');
            const closeIcon = document.getElementById('close-icon');
            
            sidebar.classList.toggle('collapsed');
            
            // Update icons - make sure close icon is visible when collapsed
            if (sidebar.classList.contains('collapsed')) {
                menuIcon.style.display = 'none';
                closeIcon.style.display = 'block';
            } else {
                menuIcon.style.display = 'block';
                closeIcon.style.display = 'none';
            }
        }

        function toggleSubMenu(button) {
            const subMenu = button.nextElementSibling;
            const isOpen = subMenu.style.display === 'block';
            const sidebar = document.getElementById('sidebar');
            
            // If sidebar is collapsed, expand it first
            if (sidebar.classList.contains('collapsed')) {
                toggleSidebar();
                setTimeout(() => {
                    openThisSubmenu(button);
                }, 300); // Wait for transition to complete
            } else {
                openThisSubmenu(button);
            }
            
            function openThisSubmenu(btn) {
                // First, remove active class from all main menu items
                const allMenuItems = document.querySelectorAll('#sidebar > ul > li');
                allMenuItems.forEach(item => {
                    // Only remove if not the current item's parent
                    if (item !== btn.closest('li')) {
                        item.classList.remove('active');
                    }
                });
                
                // Close all other submenus
                const allSubMenus = document.querySelectorAll('.sub-menu');
                allSubMenus.forEach(menu => {
                    if (menu !== subMenu) {
                        menu.style.display = 'none';
                    }
                });
                
                // Reset all dropdown buttons
                const allDropdownBtns = document.querySelectorAll('.dropdown-btn');
                allDropdownBtns.forEach(dropBtn => {
                    if (dropBtn !== btn) {
                        dropBtn.classList.remove('rotate');
                    }
                });
                
                // Toggle this submenu
                subMenu.style.display = isOpen ? 'none' : 'block';
                
                // Update button class for rotation
                if (!isOpen) {
                    btn.classList.add('rotate');
                    btn.closest('li').classList.add('active'); // Add active to parent li
                } else {
                    btn.classList.remove('rotate');
                    // Only remove active if no submenu items are active
                    if (!subMenu.querySelector('li.active')) {
                        btn.closest('li').classList.remove('active');
                    }
                }
            }
        }

        // Define the missing setActiveMenuItem function
        function setActiveMenuItem(clickedLink) {
            // Remove active class from all menu items
            const allMenuItems = document.querySelectorAll('#sidebar li');
            allMenuItems.forEach(item => item.classList.remove('active'));
            
            // Add active class to the clicked item's parent li
            const parentLi = clickedLink.closest('li');
            if (parentLi) {
                parentLi.classList.add('active');
                
                // If it's in a submenu, also activate the parent dropdown
                const parentSubMenu = parentLi.closest('.sub-menu');
                if (parentSubMenu) {
                    const parentDropdownLi = parentSubMenu.closest('li');
                    if (parentDropdownLi) {
                        parentDropdownLi.classList.add('active');
                    }
                }
            }
        }

        // Setup event handlers on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add click handlers to all regular menu links
            const menuLinks = document.querySelectorAll('#sidebar a:not(.dropdown-btn)');
            menuLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Only process if it's not a dropdown button
                    if (!this.classList.contains('dropdown-btn')) {
                        setActiveMenuItem(this);
                    }
                });
            });
            
            // Automatically open submenus that contain active menu items
            const activeSubMenuItems = document.querySelectorAll('.sub-menu li.active');
            activeSubMenuItems.forEach(item => {
                const subMenu = item.closest('.sub-menu');
                if (subMenu) {
                    subMenu.style.display = 'block';
                    const button = subMenu.previousElementSibling;
                    if (button && button.classList.contains('dropdown-btn')) {
                        button.classList.add('rotate');
                        button.closest('li').classList.add('active');
                    }
                }
            });
            
            // Check for active menu items based on current URL
            const currentPath = window.location.pathname;
            const allLinks = document.querySelectorAll('#sidebar a[href]');
            allLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    setActiveMenuItem(link);
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>

</html>