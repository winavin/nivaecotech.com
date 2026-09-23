<?php

test('welcome page response does not contain corrupted mojibake symbols', function () {
    $response = $this->get(route('home'));

    $response->assertOk();

    $content = $response->getContent();

    $corruptedPatterns = [
        'Â·' => 'Mojibake middle dot',
        'â€œ' => 'Mojibake left quote',
        'â€ ' => 'Mojibake right quote',
        'â€™' => 'Mojibake apostrophe',
        'â€”' => 'Mojibake em dash',
        'â€¢' => 'Mojibake bullet',
        "\xEF\xBF\xBD" => 'Unicode replacement character',
        'A·' => 'Corrupted middle dot variant',
    ];

    foreach ($corruptedPatterns as $pattern => $description) {
        expect($content)->not->toContain($pattern, "Welcome page contains $description: $pattern");
    }
});

test('all blade view files are free of mojibake and encoding corruption', function () {
    $viewsDir = resource_path('views');
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));

    $corruptedPatterns = [
        'Â·' => 'Mojibake middle dot (Â·)',
        'â€œ' => 'Mojibake left double quote (â€œ)',
        'â€ ' => 'Mojibake right double quote (â€ )',
        'â€™' => 'Mojibake apostrophe (â€™)',
        'â€”' => 'Mojibake em dash (â€”)',
        'â€¢' => 'Mojibake bullet (â€¢)',
        "\xEF\xBF\xBD" => 'Unicode replacement character (U+FFFD)',
        'A·' => 'Corrupted middle dot (A·)',
        "\xC3\x82\xC2\xB7" => 'Binary UTF-8 mojibake for middle dot',
    ];

    $violations = [];

    foreach ($iterator as $file) {
        if ($file->isDir()) {
            continue;
        }

        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }

        $filePath = $file->getPathname();
        $fileContent = file_get_contents($filePath);

        foreach ($corruptedPatterns as $pattern => $label) {
            if (strpos($fileContent, $pattern) !== false) {
                $violations[] = basename($filePath)." contains $label";
            }
        }
    }

    expect($violations)->toBeEmpty('Corrupted symbols found in blade views: '.implode(', ', $violations));
});
