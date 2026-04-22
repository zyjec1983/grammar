<?php
// No namespace, no "use" – we just extend the global Controller class
class WorkSheetController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->model = new WorksheetModel();
    }

    // List worksheets for a level (via GET parameter "level")
    public function index()
    {
        $level = isset($_GET['level']) ? $_GET['level'] : 'a1-a2';
        $allowed = ['a1-a2', 'b1-b2', 'c1-c2'];
        if (!in_array($level, $allowed)) {
            $level = 'a1-a2';
        }

        $worksheets = $this->model->getByLevel($level);

        $this->view('layouts/header', ['title' => 'Grammar Workshop - ' . strtoupper($level)]);
        $this->view('layouts/aside', ['worksheets' => $worksheets, 'currentLevel' => $level]);
        $this->view('worksheets/index', ['worksheets' => $worksheets, 'level' => $level]);
        $this->view('layouts/footer');
    }

    // Show a single worksheet (via GET parameter "id")
    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $worksheet = $this->model->getById($id);
        if (!$worksheet) {
            http_response_code(404);
            echo "Worksheet not found.";
            return;
        }

        $userAnswers = [];
        $results = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_answers'])) {
            $userAnswers = $this->collectAnswers($worksheet);
            $results = $this->evaluate($worksheet, $userAnswers);
        }

        $this->view('layouts/header', ['title' => $worksheet['title']]);
        $this->view('layouts/aside', ['worksheets' => $this->model->getByLevel($worksheet['level']), 'currentLevel' => $worksheet['level']]);
        $this->view('worksheets/worksheet', [
            'worksheet' => $worksheet,
            'userAnswers' => $userAnswers,
            'results' => $results
        ]);
        $this->view('layouts/footer');
    }

    private function collectAnswers($worksheet)
    {
        $answers = [];
        foreach ($worksheet['sections'] as $section) {
            foreach ($worksheet['questions'] as $idx => $q) {
                if ($q['section'] == $section) {
                    $field = "q_{$section}_{$idx}";
                    $answers[$section][$idx] = isset($_POST[$field]) ? $_POST[$field] : '';
                }
            }
        }
        return $answers;
    }

    private function evaluate($worksheet, $userAnswers)
    {
        $totalCorrect = 0;
        $totalQuestions = 0;
        $sectionScores = [];

        foreach ($worksheet['sections'] as $section) {
            $correct = 0;
            $count = 0;
            foreach ($worksheet['questions'] as $idx => $q) {
                if ($q['section'] == $section) {
                    $count++;
                    $userAns = isset($userAnswers[$section][$idx]) ? trim($userAnswers[$section][$idx]) : '';
                    $correctAns = isset($q['answer']) ? trim($q['answer']) : '';
                    if (strcasecmp($userAns, $correctAns) == 0) {
                        $correct++;
                        $totalCorrect++;
                    }
                }
            }
            $sectionScores[$section] = [
                'correct' => $correct,
                'total' => $count,
                'percent' => $count ? round(($correct / $count) * 100) : 0
            ];
            $totalQuestions += $count;
        }

        return [
            'sections' => $sectionScores,
            'total_correct' => $totalCorrect,
            'total_questions' => $totalQuestions,
            'total_percent' => $totalQuestions ? round(($totalCorrect / $totalQuestions) * 100) : 0
        ];
    }
}