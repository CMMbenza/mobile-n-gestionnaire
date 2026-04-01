// ===============================
// 🌐 DETECTION RESEAU
// ===============================

function updateNetworkStatus() {

    if (navigator.onLine) {

        console.log("🟢 En ligne");
        showMessage("Connexion rétablie", "success");

        // 🔥 UNE SEULE SYNC
        syncSales();

    } else {

        console.log("🔴 Hors ligne");
        showMessage("Mode hors connexion", "error");
    }
}

// 🔥 UN SEUL EVENT
window.addEventListener("online", updateNetworkStatus);
window.addEventListener("offline", updateNetworkStatus);

// 🔥 AU CHARGEMENT
updateNetworkStatus();

// ===============================
// 🔔 MESSAGE UI
// ===============================
function showMessage(msg, type = "info") {

    let div = document.createElement("div");

    div.innerText = msg;
    div.style.position = "fixed";
    div.style.bottom = "90px";
    div.style.left = "50%";
    div.style.transform = "translateX(-50%)";
    div.style.padding = "10px 20px";
    div.style.borderRadius = "10px";
    div.style.color = "#fff";
    div.style.zIndex = "9999";

    if (type === "success") div.style.background = "#28a745";
    if (type === "error") div.style.background = "#dc3545";
    if (type === "info") div.style.background = "#0d6efd";

    document.body.appendChild(div);

    setTimeout(() => div.remove(), 3000);
}