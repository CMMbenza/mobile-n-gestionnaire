// ===============================
// 📄 NAVIGATION AJAX
// ===============================
function loadPage(page) {

    fetch("pages/" + page)
        .then(res => res.text())
        .then(html => {

            document.getElementById("content").innerHTML = html;

            if (page === "vente.php") {
                loadProducts();
            }

        })
        .catch(() => {
            document.getElementById("content").innerHTML = "<h3>📵 Hors connexion</h3>";
        });
}

// ===============================
// 🚀 INIT APP
// ===============================
document.addEventListener("DOMContentLoaded", async () => {

    await initDB();

    loadPage("dashboard.php");

});

const user = JSON.parse(localStorage.getItem("user"));
if (user) {
    document.getElementById("username").innerText = user.username;
}