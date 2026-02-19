<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Divin Security - Dashboard</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
/* ===== HERO SECTION ===== */
.hero{
    height: 55vh;
    background: url('https://images.unsplash.com/photo-1562564055-71e051d33c19?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    position: relative;
}

.hero::before{
    content:"";
    position:absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(0,0,0,0.6);
}

.hero-content{
    position: relative;
    z-index: 2;
    padding-top: 120px;
}

/* ===== CARDS ===== */
.card-dashboard{    
    border: none;
    border-radius: 12px;
    backdrop-filter: blur(5px);
    transition: transform .3s, box-shadow .3s;
    min-height: 140px;
    box-shadow: 0 10px 25px rgba(0,0,0,.3);
}

.card-dashboard:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,.3);
}

.card-dashboard i{
    font-size: 2rem;
}

.footer-text{
    opacity: .7;
}
</style>
</head>

<body>

    <!-- NAVBAR -->
    <?php include '../header.php'; ?>
<main class="main-content">
    <!-- HERO -->
    <section class="hero text-white">
        <div class="container hero-content">
            <h1 class="fw-bold">Tableau de Bord</h1>
            <p>Bienvenue sur le tableau de bord de Divin Security.<br>
                Sélectionnez un département pour démarrer.
            </p>
        </div>
    </section>

    <!-- DASHBOARD CARDS -->
    <section class="container mt-5">
        <div class="row g-4">
            <!-- coordination-->
            <div class="col-md-6">
                <div class="card card-dashboard p-4">
                    <h5><i class="bi bi-camera-video"></i> Coordination</h5>
                    <p>Surveillance à distance</p>
                    <a href="" class="btn btn-primary">Accéder</a>
                </div>
            </div>

            <!-- Remote Monitoring -->
            <div class="col-md-6">
                <div class="card card-dashboard p-4">
                    <h5><i class="bi bi-camera-video"></i> Remote Monitoring System</h5>
                    <p>Surveillance à distance</p>
                    <a href="" class="btn btn-primary">Accéder</a>
                </div>
            </div>

            <!-- Opérations -->
            <div class="col-md-6">
                <div class="card card-dashboard p-4">
                    <h5><i class="bi bi-shield-lock"></i> Opérations</h5>
                    <p>Gestion des équipes</p>
                    <a href="" class="btn btn-primary">Accéder</a>
                </div>
            </div>

            <!-- RH -->
            <div class="col-md-6">
                <div class="card card-dashboard p-4">
                    <h5><i class="bi bi-people"></i> Ressources Humaines</h5>
                    <p>Gestion du personnel</p>
                    <a href="RH/dash-RH.html" class="btn btn-primary">Accéder</a>
                </div>
            </div>

            <!-- Administration -->
            <div class="col-md-6">
                <div class="card card-dashboard p-4">
                    <h5><i class="bi bi-file-earmark-text"></i> Administration</h5>
                    <p>Documents et contrats</p>
                    <a href="Administration/dash-admin.html" class="btn btn-primary">Accéder</a>
                </div>
            </div>

        </div>

        <p class="text-center mt-4 footer-text">
        Accès rapide aux départements clés.
        </p>

    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
