<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="row g-3">
  <!-- Total Products -->
  <div class="col-md-6">
    <a href="<?= base_url('products') ?>" class="text-decoration-none text-dark">
      <div class="card hover-shadow">
        <div class="card-body">
          <h5 class="card-title">Total Products</h5>
          <p class="display-6 mb-0"><?= esc($totalProducts) ?></p>
        </div>
      </div>
    </a>
  </div>

  <!-- Total Quantity -->
  <div class="col-md-6">
    <a href="<?= base_url('products') ?>" class="text-decoration-none text-dark">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Total Quantity In Stock</h5>
          <p class="display-6 mb-0"><?= esc($totalQty) ?></p>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Chart Section -->
<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">Stock Movements Overview</div>
      <div class="card-body">
        <canvas id="stockChart" height="100"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('stockChart').getContext('2d');
  const stockChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Stock In', 'Stock Out', 'Adjustments'],
      datasets: [{
        label: 'Stock Movements',
        data: [<?= $in_count ?>, <?= $out_count ?>, <?= $adjust_count ?>],
        backgroundColor: ['#4caf50', '#f44336', '#ff9800']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      onClick: (evt, elements) => {
        if (elements.length > 0) {
          const index = elements[0].index;
          let type = '';
          if (index === 0) type = 'IN';
          else if (index === 1) type = 'OUT';
          else if (index === 2) type = 'ADJUST';
          if (type) {
            window.location.href = `<?= base_url('movements/filter') ?>/${type}`;
          }
        }
      }
    }
  });
</script>

<?= $this->endSection() ?>
