<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Stock Movement (IN / OUT / ADJUST)</h3>

<form method="post" action="<?= site_url('movements') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <!-- Product -->
        <div class="col-md-6">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-select" required>
                <option value="">-- choose --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= old('product_id') == $p['id'] ? 'selected' : '' ?>>
                        <?= esc($p['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Type -->
        <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select" required>
                <option value="IN" <?= old('type') == 'IN' ? 'selected' : '' ?>>IN (Received)</option>
                <option value="OUT" <?= old('type') == 'OUT' ? 'selected' : '' ?>>OUT (Sent)</option>
                <option value="ADJUST" <?= old('type') == 'ADJUST' ? 'selected' : '' ?>>ADJUST (Set Quantity)</option>
            </select>
        </div>

        <!-- Quantity -->
        <div class="col-md-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= old('quantity') ?>" min="1" required>
        </div>

        <!-- Reference -->
        <div class="col-md-4">
            <label class="form-label">Reference (optional)</label>
            <input name="reference" class="form-control" value="<?= old('reference') ?>" placeholder="PO-1001 / INV-7788">
        </div>

        <!-- Notes -->
        <div class="col-md-8">
            <label class="form-label">Notes</label>
            <input name="notes" class="form-control" value="<?= old('notes') ?>">
        </div>
    </div>

    <!-- Buttons -->
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Save Movement</button>
        <a href="<?= site_url('products') ?>" class="btn btn-secondary">Cancel</a>
    </div>
</form>

<?= $this->endSection() ?>
