<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h3>New Category</h3>
<form method="post" action="/categories">
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="<?= old('name') ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <input name="description" class="form-control" value="<?= old('description') ?>">
  </div>
  <button class="btn btn-primary">Save</button>
  <a href="/categories" class="btn btn-link">Cancel</a>
</form>
<?= $this->endSection() ?>
