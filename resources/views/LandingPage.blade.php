<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris SMK Wikrama</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f8fafc;
            scroll-behavior: smooth;
        }

        .navbar {
            background: white;
            padding: 15px 30px;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 2.8rem;
        }

        .hero p {
            color: #6c757d;
        }

        /* FLOW SECTION */
        .flow {
            padding: 80px 0;
            text-align: center;
        }

        .flow h2 {
            font-weight: 700;
        }

        .flow-card {
            height: 180px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .flow-card img {
            width: 80px;
        }

        .flow-title {
            margin-top: 10px;
            font-weight: 500;
        }

        /* COLORS */
        .bg-darkblue {
            background: #020c3d;
        }

        .bg-orange {
            background: #f4a300;
        }

        .bg-purple {
            background: #a8a4d4;
        }

        .bg-green {
            background: #5ec2a3;
        }

        /* FOOTER */
        .footer {
            background: #f1f1f1;
            padding: 50px 0;
        }

        .footer h5 {
            font-weight: 600;
        }

        .footer p,
        .footer a {
            color: #6c757d;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-login {
            border-radius: 8px;
            padding: 6px 18px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 33px;
            cursor: pointer;
            color: #6c757d;
        }

        .toggle-password i {
            font-size: 18px;
        }

        .toggle-password:hover {
            color: #000;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar d-flex justify-content-between">
        <div></div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
            Login
        </button>
    </nav>

    <!-- HERO -->
    <section class="hero container">
        <div class="w-100">
            <h1>Inventaris Management of <br> SMK Wikrama</h1>
            <p>Management of incoming and outgoing items at SMK Wikrama Bogor.</p>
        </div>
    </section>

    <!-- LOGIN MODAL -->
    <div class="modal fade" id="loginModal">
        <div class="modal-dialog">
            <div class="modal-content p-3">

                <h4 class="text-center">Login</h4>

                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- PASSWORD + EYE -->
                    <div class="mb-3 position-relative">
                        <label>Password</label>

                        <input type="password" id="password" name="password" class="form-control" required>

                        <!-- ICON -->
                        <span class="toggle-password" onclick="togglePassword(this)">
                            <i class="fa-solid fa-eye-slash"></i>
                        </span>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-success">Submit</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- FLOW -->
    <section class="flow container">
        <h2>Our system flow</h2>
        <p class="text-muted">Our inventory system workflow</p>

        <div class="row mt-5 g-4">

            <div class="col-md-3">
                <div class="flow-card bg-darkblue">
                    <img src="https://cdn-icons-png.flaticon.com/512/891/891462.png">
                </div>
                <div class="flow-title">Items Data</div>
            </div>

            <div class="col-md-3">
                <div class="flow-card bg-orange">
                    <img src="https://cdn-icons-png.flaticon.com/512/2920/2920349.png">
                </div>
                <div class="flow-title">Management Technician</div>
            </div>

            <div class="col-md-3">
                <div class="flow-card bg-purple">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
                </div>
                <div class="flow-title">Managed Lending</div>
            </div>

            <div class="col-md-3">
                <div class="flow-card bg-green">
                    <img src="https://cdn-icons-png.flaticon.com/128/2417/2417791.png">
                </div>
                <div class="flow-title">All Can Borrow</div>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <section class="footer">
        <div class="container">
            <div class="row">

                <!-- Left -->
                <div class="col-md-4">
                    <p>smkwikrama@sch.id</p>
                    <p>001-7876-2876</p>
                </div>

                <!-- Middle -->
                <div class="col-md-4">
                    <h5>Our Guidelines</h5>
                    <p>Terms</p>
                    <p class="text-danger">Privacy policy</p>
                    <p>Cookie Policy</p>
                    <p>Discover</p>
                </div>

                <!-- Right -->
                <div class="col-md-4">
                    <h5>Our address</h5>
                    <p>Jalan Wangun Tengah<br>Sindangsari<br>Jawa Barat</p>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(el) {
            const password = document.getElementById("password");
            const icon = el.querySelector("i");

            if (password.type === "password") {
                password.type = "text";

                // ganti icon
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");

            } else {
                password.type = "password";

                // balikin icon
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>

</body>

</html>