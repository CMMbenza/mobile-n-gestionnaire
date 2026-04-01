<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>NGestionnaire - App</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="assets/images/logo.png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
    body {
        background: #f5f6fa;
        font-family: Arial;
    }

    /* ================= SPLASH ================= */
    #splash {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;

        background: #fff;
        /* fond blanc */
        color: #0d6efd;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        z-index: 9999;
    }

    #splash img {
        width: 90px;
        margin-bottom: 15px;
    }

    .welcome {
        margin-top: 10px;
        font-weight: bold;
        color: #0d6efd;
    }

    /* ================= CIRCLE LOADER ================= */
    .loader {
        margin-top: 25px;
        width: 60px;
        height: 60px;
        border: 6px solid #e9ecef;
        border-top: 6px solid #0d6efd;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* ================= NAVBAR ================= */
    .top-nav {
        position: fixed;
        top: 0;
        width: 100%;
        height: 60px;

        background: #42526a;
        color: white;

        display: flex;
        justify-content: space-between;
        align-items: center;

        padding: 0 15px;
        z-index: 1000;
    }

    .nav-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .logo {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .app-name {
        font-weight: bold;
    }

    .nav-btn {
        background: transparent;
        border: none;
        color: white;
        font-size: 18px;
    }

    /* ================= CONTENT ================= */
    #content {
        padding: 15px;
        margin-top: 65px;
        margin-bottom: 70px;
    }

    .page {
        animation: slideFade 0.25s ease;
    }

    @keyframes slideFade {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ================= BOTTOM NAV ================= */
    .bottom-nav {
        position: fixed;
        bottom: 15px;
        left: 10px;
        right: 10px;

        height: 70px;

        background: white;
        border-radius: 25px;

        display: flex;
        justify-content: space-around;
        align-items: center;

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);

        padding: 0 10px;
    }

    /* BUTTONS */
    .bottom-nav button {
        border: none;
        background: none;

        display: flex;
        flex-direction: column;
        align-items: center;

        color: #a0a0a0;
        font-size: 11px;

        transition: 0.3s;
        position: relative;
    }

    /* ICONS */
    .bottom-nav i {
        font-size: 18px;
    }

    /* ACTIVE */
    .bottom-nav button.active {
        color: #4f46e5;
        transform: translateY(-3px);
    }

    /* TEXT */
    .bottom-nav span {
        margin-top: 3px;
    }

    /* ================= CENTER BUTTON ================= */
    .center-btn {
        position: relative;
        top: -30px;

        width: 65px;
        height: 65px;

        border-radius: 50%;

        background: linear-gradient(135deg, #6d28d9, #4f46e5);
        color: white !important;

        display: flex;
        justify-content: center;
        align-items: center;

        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.5);

        font-size: 22px;
    }

    /* ICON CENTER WHITE */
    .center-btn i {
        color: #0066ff;
        font-size: 22px;
    }

    .center-btn span {
        color: #0066ff;
    }

    /* ACTIVE CLICK EFFECT */
    .bottom-nav button:active {
        transform: scale(0.9);
    }

    /* ================= RIPPLE ================= */
    .ripple {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        background: rgba(13, 110, 253, 0.3);
        animation: ripple 0.4s linear;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    </style>

</head>

<body>

    <!-- ================= SPLASH SCREEN ================= -->
    <div id="splash">
        <img src="assets/images/logo.png">

        <div class="welcome">Bienvenue 👋</div>

        <!-- Circle Loader -->
        <div class="loader"></div>
    </div>

    <div class="contaire">

        <!-- ================= NAVBAR ================= -->
        <div class="top-nav">

            <div class="nav-left">
                <img src="assets/images/logo.png" class="logo">
                <span class="app-name">N-Gestionnaire</span>
            </div>

            <div class="nav-right">
                <button class="nav-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
                <button class="nav-btn"><i class="fas fa-user"></i></button>
            </div>

        </div>

        <!-- ================= CONTENT ================= -->
        <div id="content">
            <h4 class="text-center mt-5">Vous êtes prét !</h4>
        </div>

        <!-- ================= BOTTOM NAV ================= -->
        <div class="bottom-nav">

            <button data-page="dashboard.php" class="active">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </button>

            <button data-page="produits.php">
                <i class="fas fa-box"></i>
                <span>Produit</span>
            </button>

            <!-- BOUTON CENTRAL -->
            <button class="center-btn" data-page="vente.php">
                <i class="fas fa-store"></i>
                <span>Vente</span>
            </button>

            <button data-page="historique.php">
                <i class="fas fa-file"></i>
                <span>Historique</span>
            </button>

            <button data-page="profil.php">
                <i class="fas fa-user"></i>
                <span>Profil</span>
            </button>

        </div>

    </div>

    <!-- ================= JS ================= -->
    <script src="assets/js/db.js"></script>
    <script src="assets/js/sync.js"></script>
    <script src="assets/js/network.js"></script>

    <script src="assets/js/vente.js"></script>
    <script src="assets/js/produits.js"></script>
    <script src="assets/js/dashboard.js"></script>
    <script src="assets/js/profil.js"></script>
    <script src="assets/js/historique.js"></script>

    <!-- ================= JS ================= -->

    <script>
    const API_BASE = "api";

    /* ================= LOAD PAGE ================= */
    function loadPage(page) {

        const content = document.getElementById('content');

        content.classList.remove('page');
        void content.offsetWidth;

        content.style.opacity = "0";

        setTimeout(() => {

            fetch('pages/' + page)
                .then(res => res.text())
                .then(data => {

                    content.innerHTML = data;
                    content.classList.add('page');
                    content.style.opacity = "1";

                    // 🔥 INIT PAGE
                    if (page === "dashboard.php") {
                        setTimeout(() => {
                            initDashboard();
                        }, 100);
                    }

                    if (page === "produits.php") {
                        setTimeout(() => {
                            initProduitsPage();
                        }, 100);
                    }

                    if (page === "vente.php") {
                        setTimeout(() => {
                            initVentePage();
                        }, 100);
                    }

                    if (page === "historique.php") {
                        setTimeout(() => {
                            initHistoriquePage();
                        }, 100);
                    }

                    if (page === "profil.php") {
                        setTimeout(() => {
                            initProfilPage();
                        }, 100);
                    }
                });

        }, 150);
    }

    /* ================= NAV ================= */
    document.querySelectorAll('.bottom-nav button').forEach(btn => {

        btn.addEventListener('click', function() {

            const page = this.getAttribute('data-page');

            if (page) loadPage(page);

        });

    });

    /* ================= SPLASH ================= */
    setTimeout(() => {

        document.getElementById("splash").style.display = "none";

        loadPage("dashboard.php");

    }, 2000);

    /* ================= LOGOUT ================= */
    function logout() {
        localStorage.removeItem("user");
        window.location = "index.php";
    }

    /* ================= PROTECTION ================= */
    if (!localStorage.getItem("user")) {
        window.location = "index.php";
    }
    if (!navigator.onLine) {
        document.body.insertAdjacentHTML("beforeend",
            `<div style="
            position:fixed;
            top:0;
            width:100%;
            background:red;
            color:white;
            text-align:center;
            padding:5px;
            z-index:9999;
        ">📴 Mode Hors Ligne</div>`
        );
    }
    </script>

    <style>
    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
    </style>

</body>

</html>