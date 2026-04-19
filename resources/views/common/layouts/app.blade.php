<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>NetXperia | Admin Dashboard</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Custom CSS -->
        <link rel="stylesheet" href="{{ asset('common-assets/css/style.css') }}">
    </head>

    <body>
        <div class="wrapper">
            {{-- Navbar --}}
            @include("common.layouts.navbar")
            {{-- Content --}}
            <div class="container-fluid mt-3">
                @yield('main-container')
            </div>
            {{-- Footer --}}
            @include("common.layouts.footer")

        </div>

        <!--jQuery -->
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Plugins -->
        <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
        <!-- SweetAlert -->
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <!-- Custom JS -->
        <script src="{{ asset('common-assets/js/main.js') }}"></script>
        <!-- Alerts -->
        @if(session('success'))
        <script>
            swal("Success!", "{{ session('success') }}", "success");
        </script>
        @endif

        @if(session('error'))
        <script>
            swal("Error!", "{{ session('error') }}", "error");
        </script>
        @endif

        @stack('scripts')

    </body>
</html>