<!-- Location: grammar\src\views\worksheets\worksheet.php -->

<main class="col-lg-9">
    <h2><?php echo htmlspecialchars($worksheet['title']); ?></h2>

    <!-- ********** Tabs navigation ********** -->
    <ul class="nav nav-tabs" id="worksheetTabs" role="tablist">
        <?php foreach ($worksheet['sections'] as $index => $section): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?php echo $index === 0 ? 'active' : ''; ?>"
                    id="tab-<?php echo $section; ?>"
                    data-bs-toggle="tab"
                    data-bs-target="#section-<?php echo $section; ?>"
                    type="button" role="tab">
                    Section <?php echo $section; ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- ********** Tab panes ********** -->
    <div class="tab-content mt-3">
        <?php foreach ($worksheet['sections'] as $index => $section): ?>
            <div class="tab-pane <?php echo $index === 0 ? 'active' : ''; ?>"
                id="section-<?php echo $section; ?>" role="tabpanel">

                <form method="post" action="<?php echo BASE_URL; ?>worksheet?id=<?php echo $worksheet['id']; ?>" class="section-form" data-section="<?php echo $section; ?>">
                    <input type="hidden" name="submitted_section" value="<?php echo $section; ?>">

                    <?php
                    $sectionQuestions = array_filter($worksheet['questions'], function ($q) use ($section) {
                        return $q['section'] == $section;
                    });
                    foreach ($sectionQuestions as $idx => $q):
                        $fieldName = "q_{$section}_{$idx}";
                        $userVal = isset($userAnswers[$section][$idx]) ? htmlspecialchars($userAnswers[$section][$idx]) : '';
                    ?>
                        <div class="mb-3">
                            <label class="form-label"><?php echo htmlspecialchars($q['text']); ?></label>
                            <?php if ($q['type'] === 'fill'): ?>
                                <input type="text" name="<?php echo $fieldName; ?>" value="<?php echo $userVal; ?>" class="form-control">
                            <?php elseif ($q['type'] === 'choice' && isset($q['options'])): ?>
                                <select name="<?php echo $fieldName; ?>" class="form-select">
                                    <option value="">-- Select --</option>
                                    <?php foreach ($q['options'] as $opt): ?>
                                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $userVal === $opt ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($opt); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                            <?php if ($results && isset($results['details'][$section][$idx])): ?>
                                <span class="text-<?php echo $results['details'][$section][$idx] ? 'success' : 'danger'; ?>">
                                    <?php echo $results['details'][$section][$idx] ? '✓' : '✗'; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" name="submit_answers" class="btn btn-primary">Check Section <?php echo $section; ?></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

     <!-- ********** Overall score display ********** -->
    <?php if ($results && isset($results['section'])): ?>
        <div class="alert alert-info mt-3">
            <strong>Section <?php echo $results['section']; ?> Score:</strong> <?php echo $results['percent']; ?>% (<?php echo $results['correct']; ?>/<?php echo $results['total']; ?>)
        </div>
    <?php endif; ?>

   
    
</main>

<!-- Include worksheet JS for progress tracking -->
<script src="/grammar/public/assets/js/worksheet.js"></script>