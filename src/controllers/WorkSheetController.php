<?php
/**
 * Location: grammar\src\controllers\WorkSheetController.php
 * 
 * Controller for grammar worksheets.
 * Handles:
 * - Listing worksheets by CEFR level (index)
 * - Displaying a single worksheet with tabs (show)
 * - Processing answers for a specific section (per‑section submission)
 */

class WorkSheetController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new WorksheetModel();
    }

    /**
     * Display list of worksheets for a given level.
     * Level is read from GET parameter 'level' (default a1-a2).
     */
    public function index()
    {
        $level = isset($_GET['level']) ? $_GET['level'] : 'a1-a2';
        $allowed = ['a1-a2', 'b1-b2', 'c1-c2'];
        if (!in_array($level, $allowed)) {
            $level = 'a1-a2';
        }

        $worksheets = $this->model->getByLevel($level);

        // Render layout and content
        $this->view('layouts/header', ['title' => 'Grammar Workshop - ' . strtoupper($level)]);
        $this->view('layouts/aside', ['worksheets' => $worksheets, 'currentLevel' => $level]);
        $this->view('worksheets/index', ['worksheets' => $worksheets, 'level' => $level]);
        $this->view('layouts/footer');
    }

    /**
     * Display a single worksheet (by id) and handle per‑section answer submission.
     * Worksheet id is read from GET parameter 'id'.
     */
    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $worksheet = $this->model->getById($id);
        if (!$worksheet) {
            http_response_code(404);
            echo "Worksheet not found.";
            return;
        }

        // Prepare variables for the view
        $userAnswers = [];   // will hold submitted answers for the current section only
        $results = null;     // will hold evaluation result for the submitted section

        // Check if a form was submitted (POST request)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_answers'])) {
            // Determine which section was submitted (hidden field in the form)
            $submittedSection = isset($_POST['submitted_section']) ? $_POST['submitted_section'] : null;
            
            // Validate that the section exists in this worksheet
            if ($submittedSection && in_array($submittedSection, $worksheet['sections'])) {
                // Collect only the answers that belong to this section
                $userAnswers = $this->collectAnswersForSection($worksheet, $submittedSection);
                // Evaluate only this section
                $results = $this->evaluateSection($worksheet, $submittedSection, $userAnswers);
            }
        }

        // Render the worksheet view with the collected data
        $this->view('layouts/header', ['title' => $worksheet['title']]);
        $this->view('layouts/aside', [
            'worksheets' => $this->model->getByLevel($worksheet['level']),
            'currentLevel' => $worksheet['level']
        ]);
        $this->view('worksheets/worksheet', [
            'worksheet'   => $worksheet,
            'userAnswers' => $userAnswers,
            'results'     => $results
        ]);
        $this->view('layouts/footer');
    }

    /**
     * Collect submitted answers for a specific section only.
     * 
     * @param array $worksheet The full worksheet data.
     * @param string $section  The section being submitted (e.g., "A").
     * @return array Associative array: $answers[$section][$questionIndex] = user answer.
     */
    private function collectAnswersForSection($worksheet, $section)
    {
        $answers = [];
        // Loop through all questions and pick only those matching the submitted section
        foreach ($worksheet['questions'] as $idx => $q) {
            if ($q['section'] == $section) {
                $fieldName = "q_{$section}_{$idx}";
                $answers[$section][$idx] = isset($_POST[$fieldName]) ? $_POST[$fieldName] : '';
            }
        }
        return $answers;
    }

    /**
     * Evaluate the answers for a single section.
     * 
     * @param array $worksheet    The full worksheet data.
     * @param string $section     The section being evaluated.
     * @param array $userAnswers  The user's answers for this section (structure from collectAnswersForSection).
     * @return array Result containing percent, correct count, total count, and the section name.
     */
    private function evaluateSection($worksheet, $section, $userAnswers)
    {
        $correct = 0;
        $total = 0;
        $details = []; // optional, can store per‑question correctness

        foreach ($worksheet['questions'] as $idx => $q) {
            if ($q['section'] == $section) {
                $total++;
                $userAnswer = isset($userAnswers[$section][$idx]) ? trim($userAnswers[$section][$idx]) : '';
                $correctAnswer = trim($q['answer']);
                
                // Case‑insensitive comparison for fill‑in; for choice we compare directly
                $isCorrect = (strcasecmp($userAnswer, $correctAnswer) == 0);
                if ($isCorrect) {
                    $correct++;
                }
                $details[$idx] = $isCorrect;
            }
        }

        $percent = ($total > 0) ? round(($correct / $total) * 100) : 0;

        return [
            'section'   => $section,      // which section was evaluated
            'correct'   => $correct,
            'total'     => $total,
            'percent'   => $percent,
            'details'   => $details       // can be used to show ✓/✗ per question
        ];
    }
}