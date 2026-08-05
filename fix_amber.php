<?php
$views_path = __DIR__ . '/resources/views';
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($views_path));
$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $filename = $file->getFilename();
        if (in_array($filename, ['alert.blade.php', 'login.blade.php', 'card-wisata.blade.php', 'dashboard.blade.php'])) {
            continue;
        }
        $content = file_get_contents($file->getPathname());
        $original = $content;
        
        $content = str_replace(
            ['bg-amber-50', 'text-amber-50', 'border-amber-100', 'border-amber-200', 'border-amber-500', 'bg-amber-400', 'text-amber-400', 'bg-amber-500', 'text-amber-500', 'bg-amber-600', 'text-amber-600', 'bg-amber-700', 'text-amber-700', 'ring-amber-500', 'shadow-amber-500'],
            ['bg-emerald-50', 'text-emerald-50', 'border-emerald-100', 'border-emerald-200', 'border-emerald-500', 'bg-emerald-400', 'text-emerald-400', 'bg-emerald-600', 'text-emerald-600', 'bg-emerald-800', 'text-emerald-800', 'bg-emerald-800', 'text-emerald-800', 'ring-emerald-600', 'shadow-emerald-600'],
            $content
        );
        
        if ($original !== $content) {
            file_put_contents($file->getPathname(), $content);
            $count++;
            echo "Updated: " . $file->getPathname() . "\n";
        }
    }
}
echo "Total updated: $count\n";
?>
