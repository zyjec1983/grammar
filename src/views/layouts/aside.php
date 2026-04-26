<!-- Desktop sidebar (visible on lg and up) -->
<nav class="col-lg-3 d-none d-lg-block sidebar">
    <div class="position-sticky pt-3">
        <h6 class="sidebar-heading">Worksheets (<?php echo strtoupper($currentLevel); ?>)</h6>
        <ul class="nav flex-column">
            <?php foreach ($worksheets as $ws): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['id']) && $_GET['id'] == $ws['id']) ? 'active fw-bold' : ''; ?>"
                        href="<?php echo BASE_URL; ?>worksheet?id=<?php echo $ws['id']; ?>">
                        <?php echo htmlspecialchars($ws['title']); ?>
                        <span class="completion-badge" data-id="<?php echo $ws['id']; ?>"></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>

<!-- Offcanvas sidebar for mobile -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="sidebarOffcanvas"
    aria-labelledby="sidebarOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarOffcanvasLabel">Worksheets</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <h6><?php echo strtoupper($currentLevel); ?></h6>
        <ul class="nav flex-column">
            <?php foreach ($worksheets as $ws): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['id']) && $_GET['id'] == $ws['id']) ? 'active fw-bold' : ''; ?>"
                        href="<?php echo BASE_URL; ?>worksheet?id=<?php echo $ws['id']; ?>">
                        <?php echo htmlspecialchars($ws['title']); ?>
                        <span class="completion-badge" data-id="<?php echo $ws['id']; ?>"></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<script>
    // Update completion badges from localStorage (works for both desktop and offcanvas)
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.GrammarProgress !== 'undefined') {
            const badges = document.querySelectorAll('.completion-badge');
            badges.forEach(badge => {
                const wsId = badge.getAttribute('data-id');
                if (window.GrammarProgress.isCompleted(wsId)) {
                    badge.innerHTML = ' ✓';
                    badge.classList.add('text-success', 'fw-bold');
                }
            });
        }
    });
</script>