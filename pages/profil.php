<div class="container mt-3">

    <h4>👤 Profil</h4>

    <div class="card p-3">

        <p><strong>Nom :</strong> <span id="userName"></span></p>
        <p><strong>Email :</strong> <span id="userEmail"></span></p>

        <button class="btn btn-danger w-100" onclick="logout()">
            🚪 Déconnexion
        </button>

    </div>

</div>

<script>
function logout() {
    localStorage.removeItem("user");
    window.location = "index.php";
}
</script>