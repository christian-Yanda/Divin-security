<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Divin Security</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- AOS Animation Library -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <?php include 'header.php'; ?>

<main class="">
    <!-- HERO AVEC VIDEO -->
    <section class="hero text-center">
        <video autoplay muted loop playsinline>
            <source src="https://cdn.pixabay.com/video/2020/08/14/47109-451445678_large.mp4" type="video/mp4">
        </video>

        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">DIVIN SECURITY</h1>
            <p class="lead">Votre sécurité, notre priorité absolue.</p>
            <a href="#services" class="btn btn-primary btn-lg mt-4">Découvrir nos services</a>
        </div>
    </section>

    <!-- À PROPOS -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6" data-aos="fade-right">
                    <h2 class="fw-bold">À propos de Divin Security</h2>
                    <p>
                        Divin Security est une entreprise spécialisée dans la protection des biens et des personnes.  
                        Nous utilisons des technologies modernes et des agents hautement formés pour garantir votre sécurité.
                    </p>
                </div>

                <div class="col-md-6 text-center" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&w=600&q=80"
                    class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4" data-aos="fade-up">Nos Services</h2>

            <div class="row g-4">

                <div class="col-md-4" data-aos="zoom-in">
                    <div class="card service-card p-4">
                        <i class="bi bi-shield-lock display-4 text-primary"></i>
                        <h5 class="mt-3">Sécurité privée</h5>
                        <p>Protection des entreprises et domiciles.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card service-card p-4">
                        <i class="bi bi-camera-video display-4 text-primary"></i>
                        <h5 class="mt-3">Surveillance</h5>
                        <p>Installation et monitoring 24/7.</p>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card service-card p-4">
                        <i class="bi bi-person-badge display-4 text-primary"></i>
                        <h5 class="mt-3">Agents formés</h5>
                        <p>Personnel certifié et professionnel.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">

            <div class="col-md-6" data-aos="fade-right">
                <h2 class="fw-bold">Contactez-nous</h2>
                <ul class="list-unstyled">
                    <li><i class="bi bi-telephone"></i> +243 8XX XXX XXX</li>
                    <li><i class="bi bi-envelope"></i> contact@divinsecurity.com</li>
                    <li><i class="bi bi-geo-alt"></i> Lubumbashi, RDC</li>
                </ul>
            </div>

            <div class="col-md-6" data-aos="fade-left">
            <form class="card p-4 shadow">
                <input type="text" class="form-control mb-3" placeholder="Votre nom">
                <input type="email" class="form-control mb-3" placeholder="Votre email">
                <textarea class="form-control mb-3" rows="4" placeholder="Votre message"></textarea>
                <button class="btn btn-primary">Envoyer</button>
            </form>
            </div>

            </div>
        </div>
    </section>
</main>
<!-- FOOTER -->
<footer class="py-4 text-center">
© 2026 Divin Security — Tous droits réservés.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 900,
    once: true
});
</script>

</body>
</html>
