<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard</title>

    <link href="{{ asset('backend/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="{{ asset('backend/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        /* 1. Kunci Tinggi Layar & Matikan Scroll Browser Utama */
        html, body {
            height: 100%;
            overflow: hidden; 
        }

        /* 2. Wrapper Utama Full Height */
        #wrapper {
            height: 100%;
            display: flex;
        }

        /* 3. Sidebar Boleh Scroll Sendiri (Jika Menu Panjang) */
        ul.sidebar {
            height: 100%;
            overflow-y: auto;
            scrollbar-width: none; /* Firefox: Sembunyikan scrollbar */
        }
        ul.sidebar::-webkit-scrollbar { 
            width: 0;  /* Chrome/Safari: Sembunyikan scrollbar */
            background: transparent;
        }

        /* 4. Konten Utama Scroll Terpisah */
        #content-wrapper {
            height: 100%;
            overflow-y: auto; /* Scroll vertikal aktif di sini */
            position: relative;
        }
    </style>
</head>

<body id="page-top" class="sidebar-toggled">
    
    <div id="wrapper">

        @include('layouts.partials.sidebar') 

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                
                @include('layouts.partials.topbar')

                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>
            
            @include('layouts.partials.footer')
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin mau keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika kamu ingin mengakhiri sesi ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('backend/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('backend/js/sb-admin-2.min.js') }}"></script>
    
    @stack('scripts')
</body>
</html>