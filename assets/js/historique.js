async function initHistoriquePage() {

    await initDB();

    const sales = await getAllSales();

    let html = "";

    if (sales.length === 0) {
        html = "<p>Aucune vente</p>";
    }

    sales.reverse().forEach(s => {

        let total = 0;

        s.cart.forEach(i => total += i.total);

        html += `
        <div class="card p-2 mb-2">
            <small>${new Date(s.date).toLocaleString()}</small><br>
            Total : <strong>${total} FC</strong><br>
            Statut : 
            <span class="${s.synced ? 'text-success' : 'text-warning'}">
                ${s.synced ? '✔ Synchronisé' : '⏳ En attente'}
            </span>
        </div>
        `;
    });

    document.getElementById("salesList").innerHTML = html;
}