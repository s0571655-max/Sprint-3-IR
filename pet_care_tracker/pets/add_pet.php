<!DOCTYPE html>
<html>
<link rel="stylesheet" href="../assets/style.css">
<?php

$errors = $errors ?? [];
$old    = $old    ?? [];

function old(string $field, array $old): string {
    return htmlspecialchars($old[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

function errorId(string $field, array $errors): string {
    return isset($errors[$field]) ? 'err-' . $field : '';
}
?>

<?php include '../includes/header.php'; ?>

<a class="skip-link" href="#main-content">Skip to main content</a>

<main id="main-content" class="page-main">

    <div class="page-banner">
        <div class="container page-banner-inner">
            <div>
                <h1 id="page-heading" class="page-banner-title">Add New Pet</h1>
                <p class="page-banner-sub">Fill in your pet's details to get started.</p>
            </div>
        </div>
    </div>

    <div class="form-page-body container">

        <?php if (!empty($errors)): ?>
        <div class="form-alert form-alert-error" role="alert" aria-live="assertive">
            <span class="form-alert-icon" aria-hidden="true">⚠️</span>
            <div>
                <strong>Please fix the following errors before saving:</strong>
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
                    action="index.php?action=save_pet" method="POST"
                    novalidate
                    aria-label="Add new pet form"
                >
                    <input type="hidden" name="csrf_token"
                           value="<?php echo htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-name">
                            Pet Name
                        </label>
                        <input
                            type="text"
                            id="field-name"
                            name="name"
                            class="form-control"
                            value="<?php echo old('name', $old); ?>"
                            placeholder="e.g. Luna"
                            maxlength="100"
                            required
                            aria-required="true"
                            <?php if (isset($errors['name'])): ?>
                            aria-describedby="err-name"
                            aria-invalid="true"
                            <?php endif; ?>
                        >
                        <?php if (isset($errors['name'])): ?>
                        <p id="err-name" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['name']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['species']) ? 'has-error' : ''; ?>">
                        <label class="form-label form-label-required" for="field-species">
                            Species
                        </label>
                        <div class="select-wrapper">
                            <select
                                id="field-species"
                                name="species"
                                class="form-control form-select"
                                required
                                aria-required="true"
                                <?php if (isset($errors['species'])): ?>
                                aria-describedby="err-species"
                                aria-invalid="true"
                                <?php endif; ?>
                            >
                                <option value="" disabled
                                    <?php echo empty($old['species']) ? 'selected' : ''; ?>>
                                    Select a species…
                                </option>
                                <?php
                                $species_options = ['Dog', 'Cat', 'Bird', 'Rabbit', 'Fish', 'Reptile', 'Other'];
                                foreach ($species_options as $sp):
                                    $selected = (($old['species'] ?? '') === $sp) ? 'selected' : '';
                                ?>
                                <option value="<?php echo htmlspecialchars($sp); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($sp); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (isset($errors['species'])): ?>
                        <p id="err-species" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['species']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group <?php echo isset($errors['breed']) ? 'has-error' : ''; ?>">
                        <label class="form-label" for="field-breed">Breed</label>
                        <input
                            type="text"
                            id="field-breed"
                            name="breed"
                            class="form-control"
                            value="<?php echo old('breed', $old); ?>"
                            placeholder="e.g. Golden Retriever"
                            maxlength="100"
                            <?php if (isset($errors['breed'])): ?>
                            aria-describedby="err-breed"
                            aria-invalid="true"
                            <?php endif; ?>
                        >
                        <?php if (isset($errors['breed'])): ?>
                        <p id="err-breed" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['breed']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-row-split">

                        <div class="form-group <?php echo isset($errors['age']) ? 'has-error' : ''; ?>">
                            <label class="form-label form-label-required" for="field-age">
                                Age
                            </label>
                            <div class="input-with-unit">
                                <input
                                    type="number"
                                    id="field-age"
                                    name="age"
                                    class="form-control"
                                    value="<?php echo old('age', $old); ?>"
                                    placeholder="0"
                                    min="0"
                                    max="99"
                                    step="1"
                                    required
                                    aria-required="true"
                                    <?php if (isset($errors['age'])): ?>
                                    aria-describedby="err-age"
                                    aria-invalid="true"
                                    <?php endif; ?>
                                >
                                <span class="input-unit" aria-hidden="true">yrs</span>
                            </div>
                            <?php if (isset($errors['age'])): ?>
                            <p id="err-age" class="form-error" role="alert">
                                <?php echo htmlspecialchars($errors['age']); ?>
                            </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group <?php echo isset($errors['weight']) ? 'has-error' : ''; ?>">
                            <label class="form-label form-label-required" for="field-weight">
                                Weight
                            </label>
                            <div class="input-with-unit">
                                <input
                                    type="number"
                                    id="field-weight"
                                    name="weight"
                                    class="form-control"
                                    value="<?php echo old('weight', $old); ?>"
                                    placeholder="0.0"
                                    min="0"
                                    max="999"
                                    step="0.1"
                                    required
                                    aria-required="true"
                                    <?php if (isset($errors['weight'])): ?>
                                    aria-describedby="err-weight"
                                    aria-invalid="true"
                                    <?php endif; ?>
                                >
                                <span class="input-unit" aria-hidden="true">lbs</span>
                            </div>
                            <?php if (isset($errors['weight'])): ?>
                            <p id="err-weight" class="form-error" role="alert">
                                <?php echo htmlspecialchars($errors['weight']); ?>
                            </p>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="form-group <?php echo isset($errors['notes']) ? 'has-error' : ''; ?>">
                        <label class="form-label" for="field-notes">Notes</label>
                        <textarea
                            id="field-notes"
                            name="notes"
                            class="form-control form-textarea"
                            rows="4"
                            placeholder="Any additional details about your pet…"
                            maxlength="1000"
                            <?php if (isset($errors['notes'])): ?>
                            aria-describedby="err-notes"
                            aria-invalid="true"
                            <?php endif; ?>
                        ><?php echo old('notes', $old); ?></textarea>
                        <?php if (isset($errors['notes'])): ?>
                        <p id="err-notes" class="form-error" role="alert">
                            <?php echo htmlspecialchars($errors['notes']); ?>
                        </p>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save">
                            ✓&nbsp; Save Pet
                        </button>
                        <a href="../index.php?action=list_pets" class="btn btn-cancel">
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