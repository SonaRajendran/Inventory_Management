<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Products</h3>
  <div>
    <a href="/movements/create" class="btn btn-outline-secondary me-2">Stock In/Out</a>
    <a href="/products/create" class="btn btn-primary">Add Product</a>
  </div>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr>
        <th>#</th><th>Name</th><th>SKU</th><th>Category</th><th>Cost</th><th>Price</th><th>Qty</th><th>Actions</th>
      </tr></thead>
      <tbody>
        <?php foreach($products as $p): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><?= esc($p['name']) ?></td>
            <td><?= esc($p['sku']) ?></td>
            <td><?= esc($p['category_name']) ?></td>
            <td><?= number_format($p['cost_price'],2) ?></td>
            <td><?= number_format($p['sell_price'],2) ?></td>
            <td><span class="badge bg-<?= ($p['quantity'] <= 0 ? 'danger' : 'success') ?>"><?= $p['quantity'] ?></span></td>
            <td>
              <a class="btn btn-sm btn-outline-secondary" href="/products/<?= $p['id'] ?>/edit">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="/products/<?= $p['id'] ?>/delete" onclick="return confirm('Delete this product?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
