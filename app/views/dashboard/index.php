<h1 class="mb-4 text-center">Users dashboard</h1>

<div id="stats-container">
    <?= $statsWidget ?>
</div>

<hr class="my-5">

<div class="row justify-content-center">
    <div class="col-lg-10">
        <?= $formWidget ?>
    </div>
</div>

<div class="mt-4">
    <h3 class="mb-3"><i class="fas fa-list"></i> Users list</h3>
    <div id="grid-container">
        <?= $gridWidget ?>
    </div>
</div>

<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>