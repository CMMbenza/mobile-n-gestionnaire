let produits = [];
let cart = [];
let selectedProduct = null;

/* INIT */
async function initVentePage() {

    console.log("VENTE INIT OK");

    await initDB(); // 🔥 OBLIGATOIRE

    loadProduits();
}

/* LOAD PRODUITS */
async function loadProduits() {

    if (navigator.onLine) {

        const res = await fetch("api/produits.php");
        const data = await res.json();

        produits = data.data;

        // 🔥 SAVE OFFLINE
        await saveProductsOffline(produits);

    } else {

        // 🔥 MODE OFFLINE
        produits = await getProductsOffline();

        alert("Mode OFFLINE activé");
    }
}

/* ================= AUTOCOMPLETE ================= */
document.addEventListener("input", function (e) {

    if (e.target.id === "searchProduct") {

        const value = e.target.value.toLowerCase();
        const suggestions = document.getElementById("suggestions");

        suggestions.innerHTML = "";

        if (!value) return;

        produits
            .filter(p => p.productName.toLowerCase().includes(value))
            .slice(0, 5)
            .forEach(p => {

                suggestions.innerHTML += `
                <button class="list-group-item list-group-item-action" data-id="${p.productCode}">
                    ${p.productName}
                </button>
                `;
            });
    }
});

/* CLICK PRODUIT */
document.addEventListener("click", function (e) {

    if (e.target.dataset.id) {

        const id = e.target.dataset.id;

        selectedProduct = produits.find(p => p.productCode == id);

        document.getElementById("searchProduct").value = selectedProduct.productName;
        document.getElementById("suggestions").innerHTML = "";

        updatePrix();
    }
});

/* UPDATE PRIX */
function updatePrix() {

    if (!selectedProduct) return;

    const type = document.getElementById("typeVente").value;

    let prix = type === "PCS"
        ? selectedProduct.prixDeVentePCS
        : selectedProduct.prixDeVentePQ;

    document.getElementById("prix").innerText = prix;
}

/* TYPE CHANGE */
document.addEventListener("change", function (e) {
    if (e.target.id === "typeVente") {
        updatePrix();
    }
});

/* ADD TO CART */
function addToCart() {

    const type = document.getElementById("typeVente").value;
    const qty = parseInt(document.getElementById("quantite").value);

    if (!selectedProduct || !qty) {
        alert("Remplis tout");
        return;
    }

    let prix = type === "PCS"
        ? selectedProduct.prixDeVentePCS
        : selectedProduct.prixDeVentePQ;

    let total = prix * qty;

    cart.push({
        product_id: selectedProduct.productCode,
        name: selectedProduct.productName,
        type: type,
        qty: qty,
        prix: prix,
        total: total
    });

    renderCart();
}

/* SUPPRIMER PRODUIT */
function removeFromCart(index) {
    cart.splice(index, 1);
    renderCart();
}

/* RENDER CART */
function renderCart() {

    let html = "";
    let total = 0;
    let items = 0;

    cart.forEach((item, index) => {

        total += item.total;
        items += item.qty;

        html += `
        <div class="card p-3 mb-2 position-relative"> 
<button class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle" onclick="removeFromCart(${index})">
    <i class="fa fa-times"></i>
</button>
    <div>
        <strong>${item.name}</strong><br>
        ${item.qty} ${item.type} x ${item.prix} = ${item.total} FC
    </div>

</div>
        `;
    });

    document.getElementById("cart").innerHTML = html;
    document.getElementById("totalAmount").innerText = total + " FC";
    document.getElementById("totalItems").innerText = items;
}

/* ================= SCANNER CODE BARRE ================= */
function scanBarcode() {

    const scannerDiv = document.getElementById("scanner");
    scannerDiv.style.display = "block";

    scannerDiv.innerHTML = "<video id='video' width='100%' autoplay></video>";

    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
        .then(stream => {

            const video = document.getElementById("video");
            video.srcObject = stream;

            const barcodeDetector = new BarcodeDetector({ formats: ['ean_13', 'code_128'] });

            const scan = () => {

                barcodeDetector.detect(video)
                    .then(codes => {

                        if (codes.length > 0) {

                            let code = codes[0].rawValue;

                            // chercher produit par code_barre
                            selectedProduct = produits.find(p => p.code_barre == code);

                            if (selectedProduct) {
                                document.getElementById("searchProduct").value = selectedProduct.productName;
                                updatePrix();
                                alert("Produit trouvé ✅");
                            } else {
                                alert("Produit non trouvé ❌");
                            }

                            stream.getTracks().forEach(track => track.stop());
                            scannerDiv.style.display = "none";

                        } else {
                            requestAnimationFrame(scan);
                        }
                    });
            };

            scan();

        })
        .catch(err => {
            console.error(err);
            alert("Caméra non disponible");
        });
}

/* ================= VALIDER ================= */
async function validerVente() {

    if (cart.length === 0) {
        alert("Panier vide");
        return;
    }

    // 🔥 ID UNIQUE GLOBAL
    const local_id = "sale_" + Date.now() + "_" + Math.random();

    const saleData = {
        cart: cart,
        local_id: local_id
    };

    if (navigator.onLine) {

        const res = await fetch("api/ventes.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(saleData)
        });

        const data = await res.json();

        // 🔥 APRES SUCCESS (online)
        if (data.success) {
            alert("✅ Vente envoyée !");
            printTicket(cart);
        }

    } else {

        // 🔥 IMPORTANT : sauvegarder AVEC local_id
        // 🔥 APRES OFFLINE
        await saveSaleOffline(saleData);

        alert("📴 Vente sauvegardée OFFLINE !");
        printTicket(cart);
    }

    cart = [];
    renderCart();
}
function printTicket(cart) {

    let content = `
    <h3 style="text-align:center;">🧾 Ticket</h3>
    <hr>
    `;

    let total = 0;

    cart.forEach(item => {

        total += item.total;

        content += `
        <div>
            ${item.name}<br>
            ${item.qty} x ${item.prix} = ${item.total} FC
        </div>
        <hr>
        `;
    });

    content += `<h4>Total : ${total} FC</h4>`;

    const win = window.open("", "", "width=300,height=600");

    win.document.write(content);
    win.document.close();

    win.print();
}