<?php
$files = [
    __DIR__ . '/resources/views/partials/footer.blade.php',
    __DIR__ . '/resources/views/profile/partials/update-profile-information-form.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $original = $content;
        
        $content = str_replace(
            ['amber-400', 'amber-500', 'amber-600', 'amber-800', 'amber-900'],
            ['emerald-500', 'emerald-600', 'emerald-800', 'emerald-800', 'emerald-900'],
            $content
        );
        
        if ($original !== $content) {
            file_put_contents($file, $content);
            echo "Updated: $file\n";
        }
    }
}
?>
