<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h3>New Product</h3>
<form method="post" action="/products">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="<?= old('name') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">SKU</label>
      <input name="sku" class="form-control" value="<?= old('sku') ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-select" required>
        <option value="">-- choose --</option>
        <?php foreach($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= set_select('category_id', $c['id']) ?>><?= esc($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Cost Price</label>
      <input type="number" step="0.01" name="cost_price" class="form-control" value="<?= old('cost_price') ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Sell Price</label>
      <input type="number" step="0.01" name="sell_price" class="form-control" value="<?= old('sell_price') ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">Initial Quantity</label>
      <input type="number" name="quantity" class="form-control" value="<?= old('quantity', 0) ?>">
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save</button>
    <a href="/products" class="btn btn-link">Cancel</a>
  </div>
</form>
<?= $this->endSection() ?>
