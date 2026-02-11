<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php if (empty($users)): ?>
        <div class="col-12 text-center text-muted">No users found.</div>
    <?php else: ?>
        <?php foreach ($users as $user): ?>
            <div class="col">
                <div class="card h-100 <?= $user->cardColor ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= htmlspecialchars($user->fullName) ?></h5>
                        <p class="card-text text-muted">
                            <?= $user->age ?> years old • <?= $user->genderLabel ?>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-center pb-3">
                        <form action="<?= BASE_URL ?>/users/delete" method="POST" onsubmit="return confirm('Sure ?');">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>