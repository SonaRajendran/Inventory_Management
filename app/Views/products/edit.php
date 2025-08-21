<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h3>Edit Product</h3>
<form method="post" action="/products/<?= $product['id'] ?>/update">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="<?= old('name', $product['name']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">SKU</label>
      <input name="sku" class="form-control" value="<?= old('sku', $product['sku']) ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select" required>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($c['id'] == old('category_id', $product['category_id'])) ? 'selected' : '' ?>>
            <?= esc($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Cost Price</label>
      <input type="number" step="0.01" name="cost_price" class="form-control" value="<?= old('cost_price', $product['cost_price']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Sell Price</label>
      <input type="number" step="0.01" name="sell_price" class="form-control" value="<?= old('sell_price', $product['sell_price']) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Quantity (current)</label>
      <input type="number" name="quantity" class="form-control" value="<?= old('quantity', $product['quantity']) ?>">
      <div class="form-text">Tip: Use Stock In/Out for daily operations.</div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Update</button>
    <a href="/products" class="btn btn-link">Cancel</a>
  </div>
</form>
<?= $this->endSection() ?>
