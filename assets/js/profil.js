function initProfilPage() {

    const user = JSON.parse(localStorage.getItem("user"));

    if (!user) return;

    document.getElementById("userName").innerText = user.name || "Utilisateur";
    document.getElementById("userEmail").innerText = user.email || "-";
}