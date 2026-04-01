function initDashboard() {

    fetch("api/dashboard.php")
        .then(res => res.json())
        .then(res => {

            if (!res.success) return;

            document.getElementById("nbProduits").innerText = res.data.produits;
            document.getElementById("nbVentes").innerText = res.data.ventes;
            document.getElementById("montantJour").innerText = res.data.montant + " FC";

        });

    loadChart();
}

// ================= GRAPH =================
function loadChart() {

    fetch("api/dashboard_chart.php")
        .then(res => res.json())
        .then(res => {

            if (!res.success) return;

            const labels = [];
            const data = [];

            res.data.forEach(row => {
                labels.push(row.jour);
                data.push(row.total);
            });

            const ctx = document.getElementById('chartVentes');

            // éviter bug double chart
            if (window.chart) {
                window.chart.destroy();
            }

            window.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventes (FC)',
                        data: data,
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    }
                }
            });

        });
}