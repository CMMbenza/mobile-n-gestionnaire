// ===============================
// 📦 CONFIGURATION DATABASE
// ===============================
const DB_NAME = "vente_app_db";
const DB_VERSION = 1;

let db;
let dbReady; // 🔥 PROMISE GLOBAL

// ===============================
// 🚀 INITIALISER LA DB
// ===============================
function initDB() {
    dbReady = new Promise((resolve, reject) => {

        const request = indexedDB.open(DB_NAME, DB_VERSION);

        request.onerror = () => reject("Erreur ouverture DB");

        request.onsuccess = () => {
            db = request.result;
            console.log("✅ DB prête");
            resolve(db);
        };

        request.onupgradeneeded = (e) => {
            db = e.target.result;

            // 🧾 PRODUITS
            if (!db.objectStoreNames.contains("products")) {
                const store = db.createObjectStore("products", { keyPath: "productCode" });
                store.createIndex("name", "productName", { unique: false });
            }

            // 🛒 VENTES
            if (!db.objectStoreNames.contains("sales")) {
                const store = db.createObjectStore("sales", { keyPath: "id", autoIncrement: true });
                store.createIndex("synced", "synced", { unique: false });
            }
        };
    });

    return dbReady;
}

// ===============================
// 📦 SAVE PRODUITS OFFLINE
// ===============================
function saveProductsOffline(products) {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("products", "readwrite");
            const store = tx.objectStore("products");

            store.clear();

            products.forEach(p => store.put(p));

            tx.oncomplete = () => resolve(true);
            tx.onerror = () => reject("Erreur save products");
        });

    });
}

// ===============================
// 📦 GET PRODUITS OFFLINE
// ===============================
function getProductsOffline() {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("products", "readonly");
            const store = tx.objectStore("products");

            const req = store.getAll();

            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject("Erreur get products");

        });

    });
}

// ===============================
// 🛒 SAVE VENTE OFFLINE
// ===============================
function saveSaleOffline(sale) {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("sales", "readwrite");
            const store = tx.objectStore("sales");

            sale.synced = false;
            sale.date = new Date();

            // 🔥 NE PAS écraser si déjà existe
            if (!sale.local_id) {
                sale.local_id = "sale_" + Date.now() + "_" + Math.random();
            }

            store.add(sale);

            tx.oncomplete = () => resolve(true);
            tx.onerror = () => reject("Erreur save sale");

        });

    });
}

// ===============================
// 🔄 GET NON SYNC SALES
// ===============================
function getUnsyncedSales() {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("sales", "readonly");
            const store = tx.objectStore("sales");

            const req = store.getAll();

            req.onsuccess = () => {
                const data = req.result.filter(s => !s.synced);
                resolve(data);
            };

            req.onerror = () => reject("Erreur get sales");

        });

    });
}

// ===============================
// 🔄 MARK SYNC
// ===============================
function markSaleAsSynced(id) {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            if (!id) {
                console.warn("⚠️ ID manquant, sync ignorée");
                resolve(false);
                return;
            }

            const tx = db.transaction("sales", "readwrite");
            const store = tx.objectStore("sales");

            const req = store.get(id);

            req.onsuccess = () => {

                let data = req.result;

                if (!data) {
                    resolve(false);
                    return;
                }

                data.synced = true;
                store.put(data);

                resolve(true);
            };

            req.onerror = () => reject("Erreur update");

        });

    });
}

// ===============================
// 🧹 CLEAN SYNCED
// ===============================
function clearSyncedSales() {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("sales", "readwrite");
            const store = tx.objectStore("sales");

            const req = store.getAll();

            req.onsuccess = () => {

                req.result.forEach(s => {
                    if (s.synced) {
                        store.delete(s.id);
                    }
                });

                resolve(true);
            };

            req.onerror = () => reject("Erreur clear");

        });

    });
}
// ===============================
// 📜 HISTORIQUE DES VENTES
// ===============================
function getAllSales() {
    return dbReady.then(() => {

        return new Promise((resolve, reject) => {

            const tx = db.transaction("sales", "readonly");
            const store = tx.objectStore("sales");

            const req = store.getAll();

            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject("Erreur historique");

        });

    });
}