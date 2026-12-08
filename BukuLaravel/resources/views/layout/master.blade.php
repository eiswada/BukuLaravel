<!DOCTYPE html>
<html lang="id">

<head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Perpustakaan</title>
     <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
     <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
     <script src="{{ asset('js/jquery.js') }}"></script>
     <script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
     <style>
          body { background-color: #f4f6f9; }
          .navbar-brand { font-weight: 700; letter-spacing: 1px; }
          .main-content { padding: 30px 0; }
     </style>
</head>

<body>
     <!-- Navbar -->
     <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
          <div class="container">
               <a class="navbar-brand" href="{{ url('/') }}">Perpustakaan</a>
               <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mr-auto">
                         @if(Auth::check())
                              <li class="nav-item">
                                   <a class="nav-link" href="{{ route('book.index') }}">Data Buku</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link" href="{{ route('book.create') }}">+ Tambah Buku</a>
                              </li>
                              @if(Auth::check() && Auth::user()->level == 'admin')
                                   <li class="nav-item">
                                        <a class="nav-link" href="{{ route('user.index') }}">Data User</a>
                                   </li>
                              @endif
                         @endif
                    </ul>

                    <ul class="navbar-nav ms-auto ml-auto">
                         @if(Auth::check())
                              <li class="nav-item dropdown">
                                   <span class="nav-link text-white">
                                        Halo, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->level }})
                                   </span>
                              </li>
                              <li class="nav-item">
                                   <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-light btn-sm ml-2 ms-2">Logout</button>
                                   </form>
                              </li>
                         @else
                              <li class="nav-item">
                                   <a class="nav-link" href="{{ route('login') }}">Login</a>
                              </li>
                              <li class="nav-item">
                                   <a class="nav-link" href="{{ route('register') }}">Register</a>
                              </li>
                         @endif
                    </ul>
               </div>
          </div>
     </nav>

     <!-- Content -->
     <div class="main-content">
          @yield('content')
     </div>

     <script src="{{ asset('js/bootstrap.min.js') }}"></script>
     <script type="text/javascript">
          $(document).ready(function() {
               if ($.fn.datepicker) {
                    $('.datepicker').datepicker({
                         format: 'yyyy/mm/dd',
                         autoclose: true
                    });
               }
          });
     </script>
</body>
</html>
