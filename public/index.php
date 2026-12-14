<?php
require_once __DIR__ . '/../lib/app.php';
require_once __DIR__ . '/../lib/view.php';
sessionOpen();
top('Як ви вивчаєте веброзробку?', '<a href="admin.php">Адміністрування</a>');
echo '<p class="lead">Чотири запитання про теми, формат занять і практику. Відповіді допоможуть підібрати вправи для наступного заняття.</p>';
if (isset($_SESSION['receipt'])) {
    echo '<section role="status"><h2>Анкету збережено</h2><p>' . esc($_SESSION['receipt']) . '</p></section>';
    unset($_SESSION['receipt']);
}
surveyForm();
bottom();
