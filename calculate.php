<?php
function safeVal($k){ return isset($_POST[$k]) ? floatval($_POST[$k]) : 0.0; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calculate'])) {
    $assignment = max(0, min(100, safeVal('assignment')));
    $test = max(0, min(100, safeVal('test')));
    $exam = max(0, min(100, safeVal('exam')));

    $total = $assignment + $test + $exam; // sum
    $average = $total / 3.0;

    // determine grade
    if ($average >= 80) {
        $grade = 'A';
    } elseif ($average >= 70) {
        $grade = 'B';
    } elseif ($average >= 60) {
        $grade = 'C';
    } elseif ($average >= 50) {
        $grade = 'D';
    } else {
        $grade = 'F';
    }

    $pass = $average >= 50 ? 'Pass' : 'Fail';

    // performance message
    if ($average >= 90) $message = 'Outstanding — keep it up!';
    elseif ($average >= 80) $message = 'Excellent performance';
    elseif ($average >= 70) $message = 'Very good work';
    elseif ($average >= 60) $message = 'Good, some improvements possible';
    elseif ($average >= 50) $message = 'Satisfactory — aim higher';
    else $message = 'Needs improvement — seek help and practice';

    // If AJAX request, return JSON
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'assignment' => $assignment,
            'test' => $test,
            'exam' => $exam,
            'total' => round($total,2),
            'average' => round($average,2),
            'grade' => $grade,
            'pass' => $pass,
            'serverMessage' => $message
        ]);
        exit;
    }

    // Fallback HTML output for direct form submit
    ?>
    <!doctype html>
    <html lang="en">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title>Grade Result</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <main style="display:flex;align-items:center;justify-content:center;min-height:80vh;padding:24px;">
        <section style="max-width:700px;width:100%">
          <div class="card">
            <h1>Grade Result</h1>
            <p>Assignment: <?php echo htmlspecialchars($assignment); ?> <br>
            Test: <?php echo htmlspecialchars($test); ?> <br>
            Exam: <?php echo htmlspecialchars($exam); ?></p>

            <h2>Total: <?php echo round($total,2); ?></h2>
            <h2>Average: <?php echo round($average,2); ?>%</h2>
            <h2>Grade: <strong><?php echo $grade; ?></strong></h2>
            <h3>Status: <?php echo $pass; ?></h3>
            <p><?php echo $message; ?></p>
            <p><a href="index.html">Back to calculator</a></p>
          </div>
        </section>
      </main>
    </body>
    </html>
    <?php
}
?>
