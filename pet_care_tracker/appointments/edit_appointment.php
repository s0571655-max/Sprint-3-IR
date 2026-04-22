<!DOCTYPE html>
<html>
<link rel="stylesheet" href="../assets/style.css">
<?php

$errors = $errors ?? [];

$appointment = $appointment ?? [
    'id'     => 1,
    'pet_id' => 1,
    'date'   => '2026-04-15',  
    'time'   => '09:00',       
    'vet'    => 'Dr. Smith',
    'reason' => 'Follow-up',
];

$pets = $pets ?? [
    ['id' => 1, 'name' => 'Luna'],
    ['id' => 2, 'name' => 'Max'],
];

$val = array_merge($appointment, $old ?? []);

function apptEditVal(string $field, array $val): string {
    return htmlspecialchars((string)($val[$field] ?? ''), ENT_QUOTES, 'UTF-8');
}

$currentPetName = '';
foreach ($pets as $p) {
    if ((int)$p['id'] === (int)$val['pet_id']) {
        $currentPetName = $p['name'];
        break;
    }
}
?>

<?php include '../includes/header.php'; ?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<main id="main-content" class="page-main">

    <div class="page-banner">
        <div class="container page-banner-inner">
            <div>
                <h1 id="page-heading" class="page-banner-title">Edit Vet Appointment</h1>
                <p class="page-banner-sub">
                    Update the appointment details
                    <?php if ($currentPetName): ?>
                    for <strong><?php echo htmlspecialchars($currentPetName); ?></strong>
                    <?php endif; ?>.
                </p>
            </div>
        </div>
    </div>

    <div class="form-page-body container">

        <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert-error" role="alert" aria-live="assertive">
            <span class="form-alert-icon" aria-hidden="true">⚠️</span>
            <div>
                <strong>Please fix the following errors before updating:</strong>
                <ul class="form-alert-list">
                    <?php foreach ($errors as $field => $message): ?>
                    <li>
                        <a href="#field-<?php echo htmlspecialchars($field); ?>">
                            <?php echo htmlspecialchars($message); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <section class="form-card" aria-labelledby="page-heading">
            <div class="form-card-body">
                <form
                    action="../dashboard.php?action=update&id=<?php echo (int)$appointment['id']; ?>"
                    method="POST"
                    novalidate
                    aria-label="Edit vet appointment form"
                >
                    <input type="hidden" name="_method"    value="PUT">
                    <input type="hidden" name="csrf_token"
                           value="<?php echo htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="form-group <?php echo isset($errors['pet_id']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-pet">
                            Pet
                        </label>
                        <div class="select-wrapper">
                            <select
                                id="field-pet"
                                name="pet_id"
                                class="form-control form-select"
                                required
                                aria-required="true"
                                <?php if (isset($errors['pet_id'])): ?>
                                aria-describedby="err-pet_id"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                                <?php foreach ($pets as $p):
                                    $selected = ((string)$val['pet_id'] === (string)$p['id']) ? 'selected' : '';
                                ?>
                                <option value="<?php echo (int)$p['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($p['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (isset($errors['pet_id'])): ?>
                        <p id="err-pet_id" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['pet_id']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-row-split">

                        <div class="form-group <?php echo isset($errors['date']) ? 'has-error' : ''; ?>">
                            <label class="form-label form-label-required" for="field-date">
                                Date
                            </label>
                            <input
                                type="date"
                                id="field-date"
                                name="date"
                                class="form-control form-control-date"
                                value="<?php echo apptEditVal('date', $val); ?>"
                                required
                                aria-required="true"
                                <?php if (isset($errors['date'])): ?>
                                aria-describedby="err-date"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                            <?php if (isset($errors['date'])): ?>
                            <p id="err-date" class="form-error" role="alert">
                                <?php echo htmlspecialchars($errors['date']); ?>
                            </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group <?php echo isset($errors['time']) ? 'has-error' : ''; ?>">
                            <label class="form-label form-label-required" for="field-time">
                                Time
                            </label>
                            <input
                                type="time"
                                id="field-time"
                                name="time"
                                class="form-control form-control-date"
                                value="<?php echo apptEditVal('time', $val); ?>"
                                required
                                aria-required="true"
                                <?php if (isset($errors['time'])): ?>
                                aria-describedby="err-time"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                            <?php if (isset($errors['time'])): ?>
                            <p id="err-time" class="form-error" role="alert">
                                <?php echo htmlspecialchars($errors['time']); ?>
                            </p>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="form-group <?php echo isset($errors['vet']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-vet">
                            Vet
                        </label>
                        <input
                            type="text"
                            id="field-vet"
                            name="vet"
                            class="form-control"
                            value="<?php echo apptEditVal('vet', $val); ?>"
                            placeholder="e.g. Dr. Smith"
                            maxlength="100"
                            required
                            aria-required="true"
                            <?php if (isset($errors['vet'])): ?>
                            aria-describedby="err-vet"
                            aria-invalid="true"
                            <?php endif; ?>
                        >
                        <?php if (isset($errors['vet'])): ?>
                        <p id="err-vet" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['vet']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['reason']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-reason">
                            Reason
                        </label>
                        <input
                            type="text"
                            id="field-reason"
                            name="reason"
                            class="form-control"
                            value="<?php echo apptEditVal('reason', $val); ?>"
                            placeholder="e.g. Annual Checkup"
                            maxlength="200"
                            required
                            aria-required="true"
                            <?php if (isset($errors['reason'])): ?>
                            aria-describedby="err-reason"
                            aria-invalid="true"
                            <?php endif; ?>
                        >
                        <?php if (isset($errors['reason'])): ?>
                        <p id="err-reason" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['reason']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save">
                            ✓&nbsp; Update Appointment
                        </button>
                        <a href="../dashboard.php" class="btn btn-cancel">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </section>

    </div>

</main>

<?php include '../includes/footer.php'; ?>
</html>