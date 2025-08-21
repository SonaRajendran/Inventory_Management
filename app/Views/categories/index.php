<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Categories</h3>
  <a href="/categories/create" class="btn btn-primary">Add Category</a>
</div>
<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach($categories as $c): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><?= esc($c['name']) ?></td>
            <td><?= esc($c['description']) ?></td>
            <td>
              <a class="btn btn-sm btn-outline-secondary" href="/categories/<?= $c['id'] ?>/edit">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="/categories/<?= $c['id'] ?>/delete" onclick="return confirm('Delete this category?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
