<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
    body {
        background: linear-gradient(135deg, #4f46e5, #0d6efd);
        height: 100vh;
        padding: 2rem;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial;
    }

    .login-card {
        background: white;
        padding: 35px;
        border-radius: 20px;
        width: 100%;
        height: 100%;

        max-width: 520px;
        max-height: 620px;

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        text-align: center;
    }

    .logo {
        width: 70px;
        margin-bottom: 10px;
    }

    h3 {
        margin-bottom: 10px;
        font-weight: bold;
        color: #333;
    }

    .subtitle {
        font-size: 13px;
        color: #777;
        margin-bottom: 20px;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px;
    }

    .btn-login {
        background: linear-gradient(135deg, #4f46e5, #0d6efd);
        border: none;
        border-radius: 12px;
        padding: 12px;
        margin-top: 25px;
        color: white;
        font-weight: bold;
        transition: 0.2s;
    }

    .btn-login:active {
        transform: scale(0.95);
    }

    .input-group-text {
        background: transparent;
        border: none;
    }

    .form-control:focus {
        outline: none;
        box-shadow: none;
    }

    .options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        margin-top: 10px;
    }

    .options label {
        cursor: pointer;
    }
    </style>

</head>

<body>

    <div class="login-card">

        <!-- LOGO -->
        <img src="assets/images/logo.png" class="logo">

        <h3>Connexion</h3>
        <div class="subtitle">Accédez à votre espace de gestion</div>

        <!-- USERNAME -->
        <div class="mb-3 input-group">
            <span class="input-group-text">
                <i class="fas fa-user"></i>
            </span>
            <input type="text" id="username" class="form-control" placeholder="Nom utilisateur">
        </div>

        <!-- PASSWORD -->
        <div class="mb-3 input-group">
            <span class="input-group-text">
                <i class="fas fa-lock"></i>
            </span>
            <input type="password" id="password" class="form-control" placeholder="Mot de passe">

            <!-- SHOW/HIDE -->
            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                <i class="fas fa-eye" id="eyeIcon"></i>
            </span>
        </div>

        <!-- OPTIONS -->
        <div class="options">
            <label>
                <input type="checkbox" id="remember"> Se souvenir de moi
            </label>
        </div>

        <!-- BUTTON -->
        <button class="btn btn-login w-100" onclick="login()">
            <i class="fas fa-sign-in-alt me-2"></i> Se connecter
        </button>

    </div>

    <script>
    // ================= SHOW / HIDE PASSWORD =================
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("eyeIcon");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

    // ================= AUTO LOAD REMEMBER =================
    window.onload = function() {
        const savedUser = localStorage.getItem("rememberUser");

        if (savedUser) {
            const user = JSON.parse(savedUser);
            document.getElementById("username").value = user.username;
            document.getElementById("password").value = user.password;
            document.getElementById("remember").checked = true;
        }
    }

    // ================= LOGIN =================
    function login() {

        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();
        const remember = document.getElementById("remember").checked;

        if (username === "" || password === "") {
            alert("Remplis tous les champs");
            return;
        }

        fetch("api/login.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    username: username,
                    password: password
                })
            })
            .then(res => res.json())
            .then(data => {

                if (data.success) {

                    // SESSION USER
                    localStorage.setItem("user", JSON.stringify(data.user));

                    // REMEMBER
                    if (remember) {
                        localStorage.setItem("rememberUser", JSON.stringify({
                            username,
                            password
                        }));
                    } else {
                        localStorage.removeItem("rememberUser");
                    }

                    window.location = "app.php";

                } else {
                    alert(data.message);
                }

            })
            .catch(err => {
                console.error(err);
                alert("Erreur serveur");
            });
    }
    </script>

</body>

</html>