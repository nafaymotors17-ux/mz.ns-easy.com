@if(Session::has('userid'))
@else
@php
        header("Location: " . URL::to('/login'), true, 302);
        exit();
    @endphp
@endif
<!doctype html>
<html lang="en">
<!-- ========== بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ ========== -->
<!--Today 18-11-2023 i started development of this Application-->
<!--Developed By => Ali Raza Ghulam Mustafa-->
<!-- ========== ٱلْحَمْدُ لِلَّٰهِ ========== -->

<head>
    <title>@yield('title') :: NS2</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">

<style>
    .card {
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#"><span class="color-primary">N</span>S EASY</a>
                <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item ms-5">
                            <a class="nav-link @yield('m1')" href="/" aria-current="page"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @yield('m2')" href="/shipments"><i class="fa fa-ship" aria-hidden="true"></i> Shipments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @yield('m3')" href="/accounts"><i class="fa fa-bank" aria-hidden="true"></i> Accounts</a>
                        </li>
                        <!--<li class="nav-item">
                            <a class="nav-link @yield('m4')" href="/finance"><i class="fa fa-money" aria-hidden="true"></i> Finance</a>
                        </li>-->
                        <li class="nav-item">
                            <a class="nav-link @yield('m5')" href="/reports"><i class="fa fa-bar-chart" aria-hidden="true"></i> Reports</a>
                        </li>
                    </ul>
                    <form class="d-flex my-2 my-lg-0">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle @yield('m6')" href="#" id="dropdownId" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user" aria-hidden="true"></i> Welcome, {{session('usernaam')}}</a>
                                <div class="dropdown-menu" aria-labelledby="dropdownId">
                                    <a class="dropdown-item" href="/profile"><i class="fa fa-user-circle" aria-hidden="true"></i> Profile</a>
                                    <a class="dropdown-item" href="/logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Logout</a>
                                </div>
                            </li>
                        </ul>
                    </form>
                </div>
            </div>
        </nav>

    </header>

    <main>
        @yield('content')
    </main>

    <footer>

    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js" integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    @yield('readyJS')
    @yield('exJS')
</body>

</html>