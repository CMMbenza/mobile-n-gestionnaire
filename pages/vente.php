<div class="container mt-3">

    <h4 class="mb-3">🛒 Vente</h4>

    <div class="row mb-3">
        <div class="col-6">
            <div class="card p-2 text-center shadow-sm">
                <small>Produits vendus</small>
                <h5 id="totalItems">0</h5>
            </div>
        </div>
        <div class="col-6">
            <div class="card p-2 text-center shadow-sm">
                <small>Montant</small>
                <h5 id="totalAmount">0 FC</h5>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-sm-12">
            <!-- AUTOCOMPLETE PRODUIT -->
            <input type="text" id="searchProduct" class="form-control mb-2" placeholder="🔍 Rechercher produit...">

            <div id="suggestions" class="list-group mb-2"></div>

        </div>
        <div class="col-xl-6 col-sm-12">
            <!-- 📷 SCANNER -->
            <button class="btn btn-dark w-100 mb-2" onclick="scanBarcode()">📷 Scanner code barre</button>

            <!-- ZONE CAMERA -->
            <div id="scanner" style="display:none;" class="mb-3"></div>
        </div>
    </div>

    <select id="typeVente" class="form-control mb-2">
        <option value="PCS">Pièce</option>
        <option value="PQ">Paquet</option>
    </select>

    <input type="number" id="quantite" class="form-control mb-2" placeholder="Quantité" value="1">

    <div class="alert alert-success">
        Prix Unitaire : <strong id="prix">0</strong> FC
    </div>

    <button class="btn btn-primary w-100 mb-2" onclick="addToCart()">
        ➕ Ajouter
    </button>

    <div id="cart"></div>

    <button class="btn btn-success w-100 mt-3" onclick="validerVente()">
        ✅ Valider
    </button>

</div>


<script>function renderCart() {
    let cartDiv = document.getElementById("cart");
    cartDiv.innerHTML = "";

    let total = 0;
    let totalItems = 0;

    cart.forEach((item, index) => {
        let itemTotal = item.qty * item.prix;
        total += itemTotal;
        totalItems += item.qty;

        cartDiv.innerHTML += `
        <div class="card p-3 mb-2 shadow-sm position-relative cart-item">

            <!-- DELETE -->
            <button class="btn btn-danger btn-sm delete-btn"
                onclick="removeFromCart(${index})">
                <i class="fa fa-times"></i>
            </button>

            <strong>${item.name}</strong>

            <div class="d-flex justify-content-between mt-2">
                <span class="text-muted">${item.qty} ${item.type}</span>
                <span class="fw-bold">${itemTotal} FC</span>
            </div>

            <!-- CONTROLE QUANTITE -->
            <div class="d-flex justify-content-between mt-2">
                <div>
                    <button class="btn btn-sm btn-outline-secondary"
                        onclick="changeQty(${index}, -1)">-</button>
                    <button class="btn btn-sm btn-outline-secondary"
                        onclick="changeQty(${index}, 1)">+</button>
                </div>
                <span class="text-primary">${item.prix} FC</span>
            </div>

        </div>
        `;
    });

    document.getElementById("totalAmount").innerText = total + " FC";
    document.getElementById("totalItems").innerText = totalItems;
}</script>