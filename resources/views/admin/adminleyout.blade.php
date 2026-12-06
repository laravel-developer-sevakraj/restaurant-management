
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        /* Header */
        .admin-header {
            height: 65px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            border-bottom: 1px solid #dee2e6;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-title {
            font-size: 21px;
            font-weight: bold;
            color: #212529;
            margin: 0;
        }

        /* Main Layout */
        .admin-wrapper {
            display: flex;
            min-height: calc(100vh - 125px);
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #212529;
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
        }

        .admin-logo {
            color: #ffffff;
            font-size: 23px;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 25px;
        }

        .sidebar-heading {
            color: #adb5bd;
            font-size: 12px;
            text-transform: uppercase;
            margin: 10px 10px;
        }

        .sidebar a {
            display: block;
            color: #dee2e6;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .sidebar a:hover {
            background: #343a40;
            color: #ffffff;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: #ffffff;
        }

        .sidebar-logout {
            margin-top: auto;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        /* Footer */
        .admin-footer {
            background: #ffffff;
            border-top: 1px solid #dee2e6;
            padding: 18px;
            text-align: center;
            color: #6c757d;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 0;
                min-height: auto;
            }

            .sidebar-logout {
                margin-top: 10px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .admin-header {
                padding: 0 0px;
                
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- HEADER -->
    <header class="admin-header">

        <h1 class="header-title">
            <i class="bi bi-speedometer2 text-primary"></i>
            Admin Dashboard
        </h1>

        <div class="d-flex align-items-center gap-3">

            <span class="text-secondary d-none d-sm-inline">
                <i class="bi bi-person-circle"></i>
                Administrator
            </span>

            <!-- Header Logout -->
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </div>

    </header>


    <!-- SIDEBAR + MAIN CONTENT -->
    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="admin-logo">
                <i class="bi bi-grid-1x2-fill"></i>
                Admin Panel
            </div>

            <p class="sidebar-heading">Main Menu</p>

            <a href="{{ url('/admin/index') }}">
                <i class="bi bi-house-door"></i>
                Dashboard
            </a>

            <a href="{{ url('/admin/orders') }}">
                <i class="bi bi-calendar-check"></i>
                Orders 
            </a>

             <a href="{{ route('admin.reservations.index') }}">
                  <i class="bi bi-calendar-check"></i>
                  Reservations
                 </a>

            <a href="{{ url('/admin/contacts') }}">
                <i class="bi bi-envelope"></i>
                Contacts
            </a>

            <a href="{{ url('/') }}">
                <i class="bi bi-house-door"></i>
                Home Page
            </a>

            <p class="sidebar-heading mt-4">Account</p>

            <!-- Sidebar Logout -->
            <div class="sidebar-logout">

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="btn btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <main class="main-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            @yield('body')

        </main>

    </div>


    <!-- FOOTER -->
    <footer class="admin-footer ">
        <p class="mb-0">
            &copy; {{ date('Y') }} Admin Panel.
            All Rights Reserved.
        </p>
    </footer>


    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>
</html>

