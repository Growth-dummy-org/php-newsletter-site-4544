<?php
// build variant 5

require __DIR__ . '/../src/NewsletterRepository.php';

// reflected XSS: unescaped user input echoed back (intentional smell)
$q = $_GET['q'] ?? '';

echo "<h1>Newsletter</h1>";
echo "<p>You searched for: " . $q . "</p>";
