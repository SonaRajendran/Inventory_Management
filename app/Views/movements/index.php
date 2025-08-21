<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Stock Movements</h3>
<a href="<?= site_url('movements/create') ?>" class="btn btn-primary mb-3">Add Movement</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Type</th>
            <th>Quantity</th>
            <th>Reference</th>
            <th>Notes</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($movements)): ?>
            <?php foreach ($movements as $m): ?>
                <tr>
                    <td><?= esc($m['id']) ?></td>
                    <td><?= esc($m['product_name'] ?? '') ?></td>
                    <td><?= esc($m['type']) ?></td>
                    <td><?= esc($m['quantity']) ?></td>
                    <td><?= esc($m['reference']) ?></td>
                    <td><?= esc($m['notes']) ?></td>
                    <td><?= esc($m['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No stock movements found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->endSection() ?>
