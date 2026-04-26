<?php
$colorClasses = ['card-color-1', 'card-color-2', 'card-color-3', 'card-color-4', 'card-color-5', 'card-color-6', 'card-color-7', 'card-color-8'];
$colorIndex = 0;
?>

<main class="col-lg-9">
    <h2>Worksheets for level <?php echo strtoupper($level); ?></h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php foreach ($worksheets as $ws): ?>
        <div class="col">
            <div class="card h-100 shadow-sm <?php echo $colorClasses[$colorIndex % count($colorClasses)]; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($ws['title']); ?></h5>
                    <p class="card-text">Practice grammar exercises.</p>
                    <a href="<?php echo BASE_URL; ?>worksheet?id=<?php echo $ws['id']; ?>" class="btn btn-light stretched-link">Start →</a>
                </div>
            </div>
        </div>
        <?php $colorIndex++; ?>
    <?php endforeach; ?>
</div>
</main>