<!DOCTYPE html>
<html>
<link rel="stylesheet" href="assets/style.css">

<?php
$pet_count   = $pet_count   ?? 2;
$visit_count = $visit_count ?? 5;
$med_count   = $med_count   ?? 1;
 $_SESSION['pets'] = [];
?>

<?php include 'includes/header.php'; ?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<main id="main-content" class="page-main">

    <section class="hero" aria-labelledby="hero-heading">
        <div class="hero-inner">
            <h1 id="hero-heading" class="hero-title">
                Welcome to your Pet Care Dashboard
            </h1>
            <p class="hero-subtitle">
                Manage pets, vet visits, medications, and daily care.
            </p>
            <div class="hero-actions">
                <a href="pets/add_pet.php" class="btn btn-primary">
                    &#43;&nbsp; Add New Pet
                </a>
                <a href="dashboard.php" class="btn btn-outline">
                    View Dashboard
                </a>
            </div>
        </div>
    </section>

    <section class="stats-section container" aria-labelledby="stats-heading">
        <h2 id="stats-heading" class="stats-section-title">Quick Stats</h2>

        <div class="stats-grid" role="list">

            <!-- Pets Card -->
            <article class="stat-card stat-card-pets" role="listitem">
                <div class="stat-icon" aria-hidden="true">🐶</div>
                <div class="stat-body">
                    <p class="stat-label">Pets</p>
                    <p class="stat-value"><?php echo htmlspecialchars((string)$pet_count); ?></p>
                </div>
            </article>

            <article class="stat-card stat-card-visits" role="listitem">
                <div class="stat-icon" aria-hidden="true">🏥</div>
                <div class="stat-body">
                    <p class="stat-label">Vet Visits</p>
                    <p class="stat-value"><?php echo htmlspecialchars((string)$visit_count); ?></p>
                </div>
            </article>

            <article class="stat-card stat-card-meds" role="listitem">
                <div class="stat-icon" aria-hidden="true">💊</div>
                <div class="stat-body">
                    <p class="stat-label">Medications</p>
                    <p class="stat-value"><?php echo htmlspecialchars((string)$med_count); ?></p>
                </div>
            </article>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
</html>