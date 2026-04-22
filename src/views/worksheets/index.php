<main class="col-lg-9">
    <h2>Worksheets for level <?php echo strtoupper($level); ?></h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($worksheets as $ws): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($ws['title']); ?></h5>
                        <p class="card-text text-muted">Click to practice grammar exercises.</p>
                        <a href="<?php echo BASE_URL; ?>worksheet?id=<?php echo $ws['id']; ?>"
                            class="btn btn-primary stretched-link">Start →</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>