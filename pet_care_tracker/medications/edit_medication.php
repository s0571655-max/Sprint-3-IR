<!DOCTYPE html>
<html>
<link rel="stylesheet" href="../assets/style.css">
<?php

$errors = $errors ?? [];

$medication = $medication ?? [
    'id'         => 1,
    'pet_id'     => 1,
    'medication' => 'Rimadyl',
    'dosage'     => '25',
    'frequency'  => 'Daily',
];

$pets = $pets ?? [
    ['id' => 1, 'name' => 'Luna'],
    ['id' => 2, 'name' => 'Max'],
];

$frequency_options = ['Daily', 'Twice Daily', '2x Daily', 'Every Other Day', 'Weekly', 'As Needed'];

$val = array_merge($medication, $old ?? []);

function medEditVal(string $field, array $val): string {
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
                <h1 id="page-heading" class="page-banner-title">Edit Medication</h1>
                <p class="page-banner-sub">
                    Update medication details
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
                    action="../dashboard.php?action=update&id=<?php echo (int)$medication['id']; ?>"
                    method="POST"
                    novalidate
                    aria-label="Edit medication form"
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

                    <div class="form-group <?php echo isset($errors['medication']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-medication">
                            Medication
                        </label>
                        <input
                            type="text"
                            id="field-medication"
                            name="medication"
                            class="form-control"
                            value="<?php echo medEditVal('medication', $val); ?>"
                            placeholder="e.g. Rimadyl"
                            maxlength="100"
                            required
                            aria-required="true"
                            <?php if (isset($errors['medication'])): ?>
                            aria-describedby="err-medication"
                            aria-invalid="true"
                            <?php endif; ?>
                        >
                        <?php if (isset($errors['medication'])): ?>
                        <p id="err-medication" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['medication']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['dosage']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-dosage">
                            Dosage
                        </label>
                        <div class="input-with-unit">
                            <input
                                type="text"
                                id="field-dosage"
                                name="dosage"
                                class="form-control"
                                value="<?php echo medEditVal('dosage', $val); ?>"
                                placeholder="e.g. 25"
                                maxlength="20"
                                required
                                aria-required="true"
                                <?php if (isset($errors['dosage'])): ?>
                                aria-describedby="err-dosage"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                            <span class="input-unit" aria-hidden="true">mg</span>
                        </div>
                        <?php if (isset($errors['dosage'])): ?>
                        <p id="err-dosage" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['dosage']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['frequency']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-frequency">
                            Frequency
                        </label>
                        <div class="select-wrapper">
                            <select
                                id="field-frequency"
                                name="frequency"
                                class="form-control form-select"
                                required
                                aria-required="true"
                                <?php if (isset($errors['frequency'])): ?>
                                aria-describedby="err-frequency"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                                <?php foreach ($frequency_options as $freq):
                                    $selected = ($val['frequency'] === $freq) ? 'selected' : '';
                                ?>
                                <option value="<?php echo htmlspecialchars($freq); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($freq); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (isset($errors['frequency'])): ?>
                        <p id="err-frequency" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['frequency']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save">
                            ✓&nbsp; Update Medication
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