/**
 * Worksheet JS: Save completion status to localStorage
 * When a worksheet is submitted and score >= 80%, mark as completed.
 */
(function() {
    const PROGRESS_KEY = 'grammar_progress';

    function refreshBadges() {
    const badges = document.querySelectorAll('.completion-badge');
    badges.forEach(badge => {
        const wsId = badge.getAttribute('data-id');
        if (window.GrammarProgress.isCompleted(wsId)) {
            badge.innerHTML = ' ✓';
            badge.classList.add('text-success', 'fw-bold');
        }
    });
}
    function getProgress() {
        const stored = localStorage.getItem(PROGRESS_KEY);
        return stored ? JSON.parse(stored) : {};
    }

    function saveProgress(worksheetId, completed) {
        const progress = getProgress();
        progress[worksheetId] = completed;
        localStorage.setItem(PROGRESS_KEY, JSON.stringify(progress));
    }

    function isCompleted(worksheetId) {
        const progress = getProgress();
        return progress[worksheetId] === true;
    }

    // After form submission, if score >= 80%, mark as completed
    const urlParams = new URLSearchParams(window.location.search);
    const worksheetId = urlParams.get('id');
    if (worksheetId && document.querySelector('.alert-info')) {
        // Get score from the alert message
        const scoreText = document.querySelector('.alert-info strong')?.innerText;
        if (scoreText) {
            const percent = parseInt(scoreText);
            if (!isNaN(percent) && percent >= 80) {
                saveProgress(worksheetId, true);
                // Optionally show a message
                console.log('Worksheet ' + worksheetId + ' completed!');
            }
        }
    }

    // Expose functions globally if needed
    window.GrammarProgress = {
        isCompleted: isCompleted,
        saveProgress: saveProgress,
        getProgress: getProgress
    };
})();