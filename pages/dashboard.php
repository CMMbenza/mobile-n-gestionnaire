<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
/* .dashboard {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
} */

.card-box {
    display: block;
    align-items: center;
    gap: 12px;

    padding: 15px;
    border-radius: 15px;

    color: white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.card-box i {
    font-size: 24px;
    opacity: 0.9;
}

.card-box h5 {
    margin: 0;
    font-size: 12px;
}

.card-box h3 {
    margin: 0;
    font-weight: bold;
}
</style>

<style>
.dashboard-container {
    padding: 10px;
}

/* GRID RESPONSIVE */
.dashboard {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

/* TABLETTE */
@media (min-width: 768px) {
    .dashboard {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* DESKTOP */
@media (min-width: 1024px) {
    .dashboard {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* CARD */
.card-box {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 15px;
    border-radius: 18px;

    color: white;

    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);

    transition: 0.3s;
}

/* HOVER EFFECT */
.card-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* ICON */
.card-box i {
    font-size: 26px;
    opacity: 0.9;
}

/* TEXT */
.card-box h5 {
    margin: 0;
    font-size: 13px;
    opacity: 0.9;
}

.card-box h3 {
    margin: 0;
    font-weight: bold;
    font-size: 20px;
}

/* COLORS (plus pro) */
.bg-primary {
    background: linear-gradient(135deg, #4f46e5, #0d6efd);
}

.bg-success {
    background: linear-gradient(135deg, #16a34a, #22c55e);
}

.bg-warning {
    background: linear-gradient(135deg, #f59e0b, #fbbf24);
}

/* MOBILE AJUSTEMENT */
@media (max-width: 480px) {
    .card-box {
        padding: 12px;
    }

    .card-box h3 {
        font-size: 18px;
    }

    .card-box i {
        font-size: 22px;
    }
}
</style>

<div class="container-fluid dashboard-container mt-3">

    <div class="row mb-2">
        <div class="col-sm-12 col-md-12 mb-3 card-box bg-primary">
            <i class="fas fa-box"></i>
            <div>
                <h5>Produits</h5>
                <h3 id="nbProduits">0</h3>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 mb-3 card-box bg-success">
            <i class="fas fa-shopping-cart"></i>
            <div>
                <h5>Ventes</h5>
                <h3 id="nbVentes">0</h3>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 mb-3 card-box bg-warning">
            <i class="fas fa-coins"></i>
            <div>
                <h5>Montant jour</h5>
                <h3 id="montantJour">0</h3>
            </div>
        </div>

    </div>
    <!-- GRAPH -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="mt-5">
        <h5 class="mb-2">📈 Ventes (7 derniers jours)</h5>
        <canvas id="chartVentes"></canvas>
    </div>
        </div>
    </div>
</div>