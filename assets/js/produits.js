const API_URL = "api";

initVentePage();

function initProduitsPage() {
    loadFilters();
    loadProducts();

    document.getElementById("search").addEventListener("input", loadProducts);
    document.getElementById("categorie").addEventListener("change", loadProducts);
    document.getElementById("sucursale").addEventListener("change", loadProducts);
}

function loadProducts() {

    const categorie = document.getElementById("categorie")?.value || "";
    const sucursale = document.getElementById("sucursale")?.value || "";
    const search = document.getElementById("search")?.value.toLowerCase() || "";

    fetch(`${API_URL}/produits.php?categorie=${categorie}&sucursale=${sucursale}`)
        .then(res => res.json())
        .then(res => {

            const list = document.getElementById("list");
            if (!list) return;

            list.innerHTML = "";

            if (!res.success || res.data.length === 0) {
                list.innerHTML = "<p>Aucun produit</p>";
                return;
            }

            res.data.forEach(p => {

                const name = p.productName || "";

                if (search && !name.toLowerCase().includes(search)) return;

                const initials = name.substring(0, 2).toUpperCase();

                list.innerHTML += `
                <div class="product-card">

                    <div class="product-avatar">
                        ${initials}
                    </div>

                    <div style="flex:1">

                        <h6>${name}</h6>

                        <small class="text-muted">
                            📂 ${p.nomCategorie || '-'} | 🏪 ${p.nomSucursale || '-'}
                        </small>

                        <div style="font-size:12px; margin-top:5px;">
                            💰 PCS: ${p.prixDeVentePCS} FC |
                            📦 PQ: ${p.prixDeVentePQ} FC |
                            📊 ${p.quantityInStock} |
                            🧱 ${p.nbre_pc} pcs
                        </div>

                    </div>

                </div>
                `;
            });

        })
        .catch(err => {
            console.error(err);
        });
}

function loadFilters() {

    fetch(`${API_URL}/categories.php`)
        .then(res => res.json())
        .then(res => {

            const select = document.getElementById("categorie");
            if (!select) return;

            res.data.forEach(c => {
                select.innerHTML += `<option value="${c.id}">${c.nomCategorie}</option>`;
            });

        });

    fetch(`${API_URL}/sucursales.php`)
        .then(res => res.json())
        .then(res => {

            const select = document.getElementById("sucursale");
            if (!select) return;

            res.data.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.nom}</option>`;
            });

        });
}