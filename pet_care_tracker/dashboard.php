<!DOCTYPE html>
<html>
<link rel="stylesheet" href="assets/style.css">
<?php
$_SESSION['pets'] = [];

$pets = $pets ?? [];

$appointments = $appointments ?? [];

$medications = $medications ?? [];

function petEmoji(string $type): string {
    return match (strtolower($type)) {
        'dog'  => '🐶',
        'cat'  => '🐱',
        'bird' => '🐦',
        'fish' => '🐠',
        default => '🐾',
    };
}
?>

<?php include 'includes/header.php'; ?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<main id="main-content" class="page-main">

    <div class="page-banner">
        <div class="container page-banner-inner">
            <div>
                <h1 class="page-banner-title">Dashboard</h1>
                <p class="page-banner-sub">Welcome back! Manage all pet care records from one place.</p>
            </div>
        </div>
    </div>

    <div class="dashboard-body container">


        <section class="dashboard-section" aria-labelledby="pets-heading">

            <div class="section-header">
                <h2 id="pets-heading" class="section-title">Pet Profiles</h2>
                <a href="pets/add_pet.php" class="btn btn-section-action">
                    &#43;&nbsp; Add New Pet
                </a>
            </div>

            <?php if (!empty($pets)): ?>
            <div class="pet-grid" role="list">
                <?php foreach ($pets as $pet): ?>
                <article class="pet-card" role="listitem">
                    <div class="pet-card-avatar" aria-hidden="true">
                        <?php echo petEmoji($pet['type']); ?>
                    </div>
                    <div class="pet-card-body">
                        <h3 class="pet-card-name"><?php echo htmlspecialchars($pet['name']); ?></h3>
                        <p class="pet-card-meta">
                            <span><?php echo htmlspecialchars($pet['type']); ?></span>
                            <span class="meta-dot" aria-hidden="true">·</span>
                            <span>Age <?php echo htmlspecialchars((string)$pet['age']); ?></span>
                            <span class="meta-dot" aria-hidden="true">·</span>
                            <span><?php echo htmlspecialchars($pet['weight']); ?></span>
                        </p>
                    </div>
                    <div class="pet-card-actions">
                        <a href="pets/edit_pet.php?action=edit&id=<?php echo (int)$pet['id']; ?>"
                           class="btn btn-sm btn-ghost-blue"
                           aria-label="Edit <?php echo htmlspecialchars($pet['name']); ?>">
                            Edit
                        </a>
                        <a href="dashboard.php?action=delete&id=<?php echo (int)$pet['id']; ?>"
                           class="btn btn-sm btn-ghost-danger"
                           aria-label="Delete <?php echo htmlspecialchars($pet['name']); ?>"
                           onclick="return confirm('Delete <?php echo htmlspecialchars($pet['name']); ?>?');">
                            Delete
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="empty-state">No pets added yet. <a href="pets.php?action=create">Add your first pet</a>.</p>
            <?php endif; ?>

        </section>


        <section class="dashboard-section" aria-labelledby="appts-heading">

            <div class="section-header">
                <h2 id="appts-heading" class="section-title">Upcoming Appointments</h2>
                <a href="appointments/add_appointment.php?action=create" class="btn btn-section-action">
                    &#43;&nbsp; Add Appointment
                </a>
            </div>

            <?php if (!empty($appointments)): ?>
            <div class="data-table" role="table" aria-label="Upcoming appointments">

                <div class="data-table-head" role="rowgroup">
                    <div class="data-row data-row-head" role="row">
                        <div class="data-cell col-pet"    role="columnheader">Pet</div>
                        <div class="data-cell col-date"   role="columnheader">Date</div>
                        <div class="data-cell col-time"   role="columnheader">Time</div>
                        <div class="data-cell col-vet"    role="columnheader">Vet</div>
                        <div class="data-cell col-reason" role="columnheader">Reason</div>
                        <div class="data-cell col-actions" role="columnheader"><span class="sr-only">Actions</span></div>
                    </div>
                </div>

                <div class="data-table-body" role="rowgroup">
                    <?php foreach ($appointments as $appt): ?>
                    <div class="data-row" role="row">
                        <div class="data-cell col-pet"    role="cell" data-label="Pet">
                            <span class="pet-badge"><?php echo htmlspecialchars($appt['pet_name']); ?></span>
                        </div>
                        <div class="data-cell col-date"   role="cell" data-label="Date">
                            <?php echo htmlspecialchars($appt['date']); ?>
                        </div>
                        <div class="data-cell col-time"   role="cell" data-label="Time">
                            <?php echo htmlspecialchars($appt['time']); ?>
                        </div>
                        <div class="data-cell col-vet"    role="cell" data-label="Vet">
                            <?php echo htmlspecialchars($appt['vet']); ?>
                        </div>
                        <div class="data-cell col-reason" role="cell" data-label="Reason">
                            <?php echo htmlspecialchars($appt['reason']); ?>
                        </div>
                        <div class="data-cell col-actions" role="cell">
                            <div class="row-actions">
                                <a href="appointments/edit_appointment.php?action=edit&id=<?php echo (int)$appt['id']; ?>"
                                   class="btn btn-sm btn-ghost-blue"
                                   aria-label="Edit appointment for <?php echo htmlspecialchars($appt['pet_name']); ?>">
                                    Edit
                                </a>
                                <a href="dashboard.php?action=delete&id=<?php echo (int)$appt['id']; ?>"
                                   class="btn btn-sm btn-ghost-danger"
                                   aria-label="Delete appointment for <?php echo htmlspecialchars($appt['pet_name']); ?>"
                                   onclick="return confirm('Delete this appointment?');">
                                    Delete
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
            <?php else: ?>
            <p class="empty-state">No upcoming appointments. <a href="appointments.php?action=create">Schedule one</a>.</p>
            <?php endif; ?>

        </section>


        <section class="dashboard-section" aria-labelledby="meds-heading">

            <div class="section-header">
                <h2 id="meds-heading" class="section-title">Medications Due</h2>
                <a href="medications/add_medication.php?action=create" class="btn btn-section-action">
                    &#43;&nbsp; Add Medication
                </a>
            </div>

            <?php if (!empty($medications)): ?>
            <div class="data-table" role="table" aria-label="Medications due">

                <div class="data-table-head" role="rowgroup">
                    <div class="data-row data-row-head" role="row">
                        <div class="data-cell col-pet"       role="columnheader">Pet</div>
                        <div class="data-cell col-med-name"  role="columnheader">Medication</div>
                        <div class="data-cell col-dose"      role="columnheader">Dose</div>
                        <div class="data-cell col-freq"      role="columnheader">Frequency</div>
                        <div class="data-cell col-status"    role="columnheader">Status</div>
                        <div class="data-cell col-actions"   role="columnheader"><span class="sr-only">Actions</span></div>
                    </div>
                </div>

                <div class="data-table-body" role="rowgroup">
                    <?php foreach ($medications as $med): ?>
                    <div class="data-row data-row-med" role="row">
                        <div class="data-cell col-pet"      role="cell" data-label="Pet">
                            <span class="pet-badge"><?php echo htmlspecialchars($med['pet_name']); ?></span>
                        </div>
                        <div class="data-cell col-med-name" role="cell" data-label="Medication">
                            <strong><?php echo htmlspecialchars($med['name']); ?></strong>
                        </div>
                        <div class="data-cell col-dose"     role="cell" data-label="Dose">
                            <?php echo htmlspecialchars($med['dose']); ?>
                        </div>
                        <div class="data-cell col-freq"     role="cell" data-label="Frequency">
                            <?php echo htmlspecialchars($med['frequency']); ?>
                        </div>
                        <div class="data-cell col-status"   role="cell" data-label="Status">
                            <span class="status-badge status-<?php echo htmlspecialchars($med['status']); ?>">
                                <?php echo htmlspecialchars($med['status_label']); ?>
                            </span>
                        </div>
                        <div class="data-cell col-actions"  role="cell">
                            <div class="row-actions">
                                <a href="medications.php?action=mark_given&id=<?php echo (int)$med['id']; ?>"
                                   class="btn btn-sm btn-teal"
                                   aria-label="Mark <?php echo htmlspecialchars($med['name']); ?> as given for <?php echo htmlspecialchars($med['pet_name']); ?>">
                                    Mark Given
                                </a>
                                <a href="medication.edit_medication.php?action=edit&id=<?php echo (int)$med['id']; ?>"
                                   class="btn btn-sm btn-ghost-blue"
                                   aria-label="Edit <?php echo htmlspecialchars($med['name']); ?>">
                                    Edit
                                </a>
                                <a href="dashboard.php?action=delete&id=<?php echo (int)$med['id']; ?>"
                                   class="btn btn-sm btn-ghost-danger"
                                   aria-label="Delete <?php echo htmlspecialchars($med['name']); ?>"
                                   onclick="return confirm('Delete this medication?');">
                                    Delete
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
            <?php else: ?>
            <p class="empty-state">No medications logged. <a href="medications.php?action=create">Add one</a>.</p>
            <?php endif; ?>

        </section>

    </div>

</main>

<?php include 'includes/footer.php'; ?>
</html>