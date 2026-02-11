<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Add a person</h5>
    </div>
    <div class="card-body">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/users/store" method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="first_name" placeholder="Firstname" 
                           value="<?= $_SESSION['old']['first_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" name="last_name" placeholder="Lastname" 
                           value="<?= $_SESSION['old']['last_name'] ?? '' ?>" required>
                </div>
                <div class="col-md-2">
                    <input type="number" class="form-control" name="age" placeholder="Age" 
                           value="<?= $_SESSION['old']['age'] ?? '' ?>" required>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="gender">
                        <option value="M">Man</option>
                        <option value="F">Woman</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add</button>
            </div>
        </form>
        <?php unset($_SESSION['old']); ?>
    </div>  
</div>