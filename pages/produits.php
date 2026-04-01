<div class="container mt-3">

    <h4 class="mb-3">📦 Produits</h4>

    <!-- FILTRES -->
    <div class="mb-3">
        <input type="text" id="search" class="form-control mb-2" placeholder="🔍 Rechercher...">

        <select id="categorie" class="form-control mb-2">
            <option value="">Toutes catégories</option>
        </select>

        <select id="sucursale" class="form-control">
            <option value="">Toutes succursales</option>
        </select>
    </div>

    <!-- LISTE -->
    <div id="list"></div>

</div>

<style>
.product-card {
    display: flex;
    gap: 12px;
    padding: 12px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    margin-bottom: 10px;
}

.product-avatar {
    width: 55px;
    height: 55px;
    border-radius: 12px;
    background: linear-gradient(135deg, #4f46e5, #0d6efd);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>

<script>
const API_URL = "../api";

function loadProducts() {

    const categorie = document.getElementById("categorie").value;
    const sucursale = document.getElementById("sucursale").value;
    const search = document.getElementById("search").value.toLowerCase();

    fetch(`${API_URL}/produits.php?categorie=${categorie}&sucursale=${sucursale}`)
        .then(res => res.json())
        .then(res => {

            const list = document.getElementById("list");
            list.innerHTML = "";

            if (!res.success || res.data.length === 0) {
                list.innerHTML = "<p>Aucun produit</p>";
                return;
            }

            res.data.forEach(p => {

                // sécurité
                const name = p.productName || "";

                if (search && !name.toLowerCase().includes(search)) return;

                const initials = name.substring(0, 2).toUpperCase();

                list.innerHTML += `
                <div class="product-card">

                    <div class="product-avatar">
                        ${initials}
                    </div>

                    <div class="product-info">

                        <h6>${p.productName}</h6>

                        <small class="text-muted">
                            📂 ${p.nomCategorie || '-'} | 🏪 ${p.nomSucursale || '-'}
                        </small>

                        <div class="product-meta">
                            <span>💰 ${p.prixDeVentePCS} FC</span>
                            <span>📦 ${p.prixDeVentePQ} FC</span>
                            <span>📊 Stock: ${p.quantityInStock}</span>
                            <span>🧱 ${p.nbre_pc} pcs</span>
                        </div>

                    </div>

                </div>
            `;
            });

        })
        .catch(err => {
            console.error(err);
            document.getElementById("list").innerHTML = "Erreur chargement";
        });
}

function loadFilters() {

    fetch(`${API_URL}/categories.php`)
        .then(res => res.json())
        .then(res => {

            const select = document.getElementById("categorie");

            res.data.forEach(c => {
                select.innerHTML += `<option value="${c.id}">${c.nomCategorie}</option>`;
            });

        });

    fetch(`${API_URL}/sucursales.php`)
        .then(res => res.json())
        .then(res => {

            const select = document.getElementById("sucursale");

            res.data.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.nom}</option>`;
            });

        });

}

// EVENTS
document.getElementById("search").addEventListener("input", loadProducts);
document.getElementById("categorie").addEventListener("change", loadProducts);
document.getElementById("sucursale").addEventListener("change", loadProducts);

// INIT
loadFilters();
loadProducts();
</script>