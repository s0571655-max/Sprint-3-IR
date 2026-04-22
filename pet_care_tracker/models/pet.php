<!DOCTYPE html>
<html>
<link rel="stylesheet" href="../assets/style.css">
<?php

$pets = $pets ?? [['id' => 1,
    'name' => 'Luna',
    'species' => 'Dog',
    'breed' => 'Golden Retriever',
    'age' => 4,
    'weight' => '62 lbs',
    'notes' => 'Aggressive'],
    ['id' => 2,
    'name' => 'Max',
    'species' => 'Cat',
    'breed' => 'Orange',
    'age' => 2,
    'weight' => '10 lbs',
    'notes' => 'Shy'],];



include '../includes/header.php';
?>

<main id="main-content" class="page-main">

    <div class="form-card-body">
        <div>
            <h1>Pets</h1>
            <p>Manage your pet profiles</p>
        </div>
    </div>

    <div>

        <section class="dashboard-section" aria-labelledby="appts-heading">

            <div id="pets-heading" class="section-title">
                <h2>All Pets</h2>
                <a href="../pets/add_pet.php" class="btn btn-section-action">Add New Pet</a>
            </div>

            <?php if ($pets): ?>
                <div class="pet-grid" role="list">

                    <?php foreach ($pets as $pet): ?>
                        <div>
                            <article class="pet-card" role="listitem">
                            <div>
                            <h3 id="pets-heading" class="section-title">
                                <?= htmlspecialchars($pet['name']); ?>
                            </h3>
                            
                            <p>
                                Species: <?= $pet['species']; ?> <br>  
                                Breed: <?= $pet['breed']; ?> <br>
                                Age: <?= $pet['age']; ?> <br>
                                Weight: <?= $pet['weight']; ?> <br>
                                Notes: <?= $pet['notes']; ?>
                            </p>
                            </div>
                            
                            <div>
                                <a class="btn btn-sm btn-ghost-blue"
                                    aria-label="Edit" 
                                    href="../pets/edit_pet.php?id=<?= $pet['id']; ?>" >Edit</a>

                                <a class="btn btn-sm btn-ghost-danger"
                                    aria-label="Delete"
                                    href="../pets/index.php?action=delete_pet&id=<?= $pet['id']; ?>" 
                                   onclick="return confirm('Delete this pet?');">
                                   Delete
                                </a>
                            </div>
                        </article>

                        </div>
                    <?php endforeach; ?>

                </div>
            <?php else: ?>
                <p>No pets found.</p>
            <?php endif; ?>

        </section>

    </div>

</main>

<?php include '../includes/footer.php'; ?>
</html>