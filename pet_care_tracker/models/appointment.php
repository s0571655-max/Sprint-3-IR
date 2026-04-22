<!DOCTYPE html>
<html>
<link rel="stylesheet" href="../assets/style.css">
<?php

$appointments = $appointments ?? [];

$errors = $errors ?? [];
$old    = $old ?? [];



function old($field, $old) {
    return htmlspecialchars($old[$field] ?? '');
}

include '../includes/header.php';
?>

<main id="main-content" class="page-main">

    <div class="form-card-body">
        <div>
            <h1>Appointments</h1>
            <p>Manage your appointments</p>
        </div>
    </div>

    <div>

        <section class="dashboard-section" aria-labelledby="appts-heading">

            <div>
                <h2 id="pets-heading" class="section-title">All Appointments</h2>
                <a href="../appointments/add_appointment.php" class="btn btn-section-action">Add New Appointment</a>
            </div>

            <?php if ($appointments): ?>
                <div class="pet-grid" role="list">
                        <div>
                            <article class="pet-card" role="listitem">
                            <div>Pet</div>
                            <div>Date</div>
                            <div>Time</div>
                            <div>Vet</div>
                            <div>Reason</div>
                            <div></div>

                            <?php foreach ($appointments as $appt): ?>
                            
                            <<div>
                                

                                <div>
                                    <span class="input-unit" aria-hidden="true">
                                        <?= htmlspecialchars($appt['pet_name']); ?>
                                    </span>
                                </div>

                                <div>
                                    <?= htmlspecialchars($appt['date']); ?>
                                </div>

                                <div>
                                    <?= htmlspecialchars($appt['time']); ?>
                                </div>

                                <div>
                                    <?= htmlspecialchars($appt['vet']); ?>
                                </div>

                                <div>
                                    <?= htmlspecialchars($appt['reason']); ?>
                                </div>

                                <div>
                                    <div>

                                        <a href="../appointments/edit_appointment.php?action=edit_appointment&id=<?= $appt['id']; ?>">
                                            Edit
                                        </a>

                                        <a class="btn btn-sm btn-ghost-danger"
                                            aria-label="Delete" 
                                            href="../appointments/index.php?action=delete_appointment&id=<?= $appt['id']; ?>"
                                           onclick="return confirm('Delete this appointment?');">
                                            Delete
                                        </a>

                                    </div>
                                </div>
                                </article>
                            </div>
                    <?php endforeach; ?>

                </div>
            <?php else: ?>
                <p>No appointments found.</p>
            <?php endif; ?>

        </section>

    </div>

</main>

<?php include '../includes/footer.php'; ?>
</html>