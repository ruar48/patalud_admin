<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Font Awesome CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS & Buttons Extension -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .gg:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .sidebar {
            height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .main-content {
            flex-grow: 1;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 10px;
        }

        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }

        /* Sidebar Styling */
        /* Sidebar Styling */
        .sidebar {
            height: 100vh;
            background-color: #2f3a55;
            /* Lighter color */
            padding-top: 20px;
            position: fixed;
            width: 250px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Floating effect */
            z-index: 1000;
        }

        .sidebar-header {
            margin-bottom: 30px;
        }

        .user-avatar img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border: 2px solid #fff;
        }

        /* Sidebar Link Styles */
        .sidebar-menu {
            padding: 20px;
        }

        .sidebar-link {
            display: block;
            padding: 10px;
            color: #333;
            text-decoration: none;
            font-size: 16px;
            margin-bottom: 10px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        .sidebar-link i {
            margin-right: 10px;
        }

        /* Hover Effect */
        .sidebar-link:hover {
            background-color: #007bff;
            color: white;
        }

        /* Active Link (when the route is active) */
        .sidebar-link.active {
            background-color: #0056b3;
            color: white;
        }

        /* Optional: Add a transition effect for background and color */
        .sidebar-link:hover,
        .sidebar-link.active {
            transition: background-color 0.3s, color 0.3s;
        }
    </style>

</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="sidebar-header text-center mb-4">
                    <div class="user-avatar mb-2">
                        <img src="https://c8.alamy.com/comp/R5YAEG/gear-and-the-word-admin-3d-illustration-R5YAEG.jpg"
                            alt="User Avatar" class="rounded-circle">
                    </div>
                    <div class="text-white fw-bold fs-4">Admin Panel</div>
                    {{-- <p class="text-white small">Welcome, {{ Auth::user()->name }}!</p> --}}
                </div>

                <div class="sidebar-menu">
                   @auth
        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>



            <a href="{{ route('questions.index') }}"
               class="sidebar-link {{ request()->routeIs('questions.index') ? 'active' : '' }}">
                <i class="fas fa-question-circle"></i> Questions
            </a>

            <a href="{{ route('reports') }}"
               class="sidebar-link {{ request()->routeIs('reports') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Reports
            </a>

        {{-- SUPERADMIN --}}
        @elseif(auth()->user()->role === 'superadmin')

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>

            <a href="{{ route('users') }}"
               class="sidebar-link {{ request()->routeIs('users') ? 'active' : '' }}">
                <i class="fas fa-user"></i> Manage Users
            </a>

            <a href="{{ route('categories') }}"
               class="sidebar-link {{ request()->routeIs('categories') ? 'active' : '' }}">
                <i class="fas fa-list"></i> Category
            </a>

            <a href="{{ route('questions.index') }}"
               class="sidebar-link {{ request()->routeIs('questions.index') ? 'active' : '' }}">
                <i class="fas fa-question-circle"></i> Questions
            </a>

            <a href="{{ route('reports') }}"
               class="sidebar-link {{ request()->routeIs('reports') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Reports
            </a>

        @endif
    @endauth

    {{-- LOGOUT (VISIBLE TO ALL LOGGED-IN USERS) --}}
    @auth
        <a href="#" class="sidebar-link"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @endauth
                </div>


            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand navbar-light sticky-top">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">Dashboard</span>
                        <form class="d-flex ms-auto">
                            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                            <button class="btn btn-outline-primary" type="submit">Search</button>
                        </form>
                    </div>
                </nav>


                @yield('content')




            </main>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>

    <script>
        $(document).ready(function () {
            $('#questionsTable').DataTable({
                dom: '<"d-flex justify-content-between align-items-center mb-3"lBf>rt<"bottom mt-3"ip>',
                buttons: [
                    {
                        extend: 'copy',
                        text: 'Copy',
                        className: 'btn btn-sm',
                        titleAttr: 'Copy Table',
                        init: function (api, node, config) {
                            $(node).css({
                                backgroundColor: '#6c757d',
                                color: '#fff',
                                border: 'none',
                                padding: '5px 10px',
                                borderRadius: '4px',
                                marginRight: '5px',
                                cursor: 'pointer'
                            });
                        }
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        className: 'btn btn-sm',
                        init: function (api, node, config) {
                            $(node).css({
                                backgroundColor: '#198754',
                                color: '#fff',
                                border: 'none',
                                padding: '5px 10px',
                                borderRadius: '4px',
                                marginRight: '5px',
                                cursor: 'pointer'
                            });
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        className: 'btn btn-sm',
                        init: function (api, node, config) {
                            $(node).css({
                                backgroundColor: '#0d6efd',
                                color: '#fff',
                                border: 'none',
                                padding: '5px 10px',
                                borderRadius: '4px',
                                marginRight: '5px',
                                cursor: 'pointer'
                            });
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        className: 'btn btn-sm',
                        init: function (api, node, config) {
                            $(node).css({
                                backgroundColor: '#dc3545',
                                color: '#fff',
                                border: 'none',
                                padding: '5px 10px',
                                borderRadius: '4px',
                                marginRight: '5px',
                                cursor: 'pointer'
                            });
                        }
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        className: 'btn btn-sm',
                        init: function (api, node, config) {
                            $(node).css({
                                backgroundColor: '#0dcaf0',
                                color: '#000',
                                border: 'none',
                                padding: '5px 10px',
                                borderRadius: '4px',
                                cursor: 'pointer'
                            });
                        }
                    }
                ],
                responsive: true,
                scrollX: true,
                order: [[0, 'asc']]

            });
        });
    </script>


</body>

</html>
