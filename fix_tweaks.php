<?php
$f = file_get_contents("d:/kkn-umkm/resources/views/umkm/index.blade.php");
$f = str_replace("shadow-amber-600/20", "shadow-emerald-600/20", $f);
file_put_contents("d:/kkn-umkm/resources/views/umkm/index.blade.php", $f);

$f = file_get_contents("d:/kkn-umkm/resources/views/umkm/show.blade.php");
$f = str_replace("to-amber-50/50", "to-emerald-50/50", $f);
file_put_contents("d:/kkn-umkm/resources/views/umkm/show.blade.php", $f);

$f = file_get_contents("d:/kkn-umkm/resources/views/wisata/show.blade.php");
$f = str_replace("to-amber-50", "to-emerald-50", $f);
file_put_contents("d:/kkn-umkm/resources/views/wisata/show.blade.php", $f);

$f = file_get_contents("d:/kkn-umkm/resources/views/welcome.blade.php");
$f = str_replace("group-hover:text-amber-300", "group-hover:text-emerald-300", $f);
file_put_contents("d:/kkn-umkm/resources/views/welcome.blade.php", $f);

echo "Done tweaks";
?>
