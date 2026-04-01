// ===============================
// 🔄 SYNCHRONISATION AUTOMATIQUE
// ===============================

// 🔒 empêcher double sync en même temps
let syncing = false;

async function syncSales() {

    // 🚫 bloque si déjà en cours
    if (syncing) {
        console.log("⏳ Sync déjà en cours...");
        return;
    }

    syncing = true;

    try {

        const sales = await getUnsyncedSales();

        if (sales.length === 0) {
            console.log("✅ Rien à synchroniser");
            syncing = false;
            return;
        }

        console.log("🔄 Synchronisation...", sales);

        showMessage("🔄 Synchronisation en cours...", "info");

        for (let sale of sales) {

            if (!sale.local_id) {
                console.warn("⚠️ Vente sans local_id ignorée");
                continue;
            }

            try {

                const response = await fetch("api/ventes.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        cart: sale.cart,
                        local_id: sale.local_id
                    })
                });

                const result = await response.json();

                if (result.success) {

                    await markSaleAsSynced(sale.id);

                    console.log("✅ Vente synchronisée ID:", sale.id);

                } else {

                    console.warn("❌ Erreur serveur:", result.message);

                }
                if (result.message === "Déjà enregistré") {
                    console.log("⚠️ Vente déjà existante ignorée");
                }

            } catch (err) {

                console.error("❌ Erreur envoi vente:", err);

            }
        }

        // 🧹 nettoyer les ventes synchronisées
        await clearSyncedSales();

        showMessage("✅ Synchronisation terminée", "success");

    } catch (error) {

        // console.error("❌ Sync globale error:", error.message || error);

        showMessage("❌ Erreur synchronisation", "error");

    } finally {

        // 🔓 débloquer sync
        syncing = false;
    }
}