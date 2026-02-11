<div class="row mb-4">
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Users</div>
            <div class="card-body">
                <h2 class="card-title"><i class="fas fa-users"></i> <?= $stats->totalUsers ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">AVG Age</div>
            <div class="card-body">
                <h2 class="card-title"><i class="fas fa-birthday-cake"></i> <?= number_format($stats->averageAge, 1) ?> ans</h2>
            </div>
        </div>
    </div>
</div>