<!DOCTYPE html>
<html lang="en">

<head>
 
    <title>Stylish Medicine Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        @livewireStyles
  <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: #1f2937;
            padding-top: 1.5rem;
            transition: width 0.3s;
            overflow-y: auto;
        }

        .sidebar h3 {
            color: #fff;
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #3b82f6;
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #fff;
        }

        /* Content */
        .content {
            margin-left: 250px;
            padding: 2rem;
            transition: margin-left 0.3s;
        }

        /* Card styling */
        .card {
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* Responsive */
        @media(max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
            }
        }

        @media(max-width: 576px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Dashboard</h3>
        <nav class="nav flex-column">
            <a class="nav-link active" href="addmedicine"><i class="bi bi-capsule"></i> Add Medicine</a>
            <a class="nav-link" href="supplier"><i class="bi bi-truck"></i> Add Suppliers</a>
            <a class="nav-link" href="purchasemedicine"><i class="bi bi-card-checklist"></i> Purchase Medicines</a>
              <a class="nav-link" href="viewmedicines"><i class="bi bi-card-checklist"></i> View All Medicines</a>
            <a class="nav-link" href="#"><i class="bi bi-gear"></i> Settings</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="content">

        @yield('content')
    </div>

        @livewireScripts
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>