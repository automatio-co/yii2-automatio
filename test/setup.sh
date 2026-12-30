#!/bin/bash
# setup.sh <folder of the app>: adds the extension and the test pages to a fresh yiisoft/yii2-app-basic.
set -e
here=$(cd "$(dirname "$0")" && pwd)
cd "$1"
cp -r "$here"/app/* .
for file in config/web.php config/console.php; do
  php -r '
    $s = file_get_contents($argv[1]);
    if (strpos($s, "automatio") === false) {
      $c = "\n        \"automatio\" => [\"class\" => \\automatio\\yii2\\Automatio::class, \"apiKey\" => getenv(\"AUTOMATIO_API_KEY\")],";
      file_put_contents($argv[1], preg_replace("/\x27components\x27 => \[/", "$0" . str_replace("\\", "\\\\", $c), $s, 1));
    }' "$file"
done
# German pages with ?lang=de
grep -q 'lang' config/web.php || sed -i "s/'id' => 'basic',/'id' => 'basic', 'language' => (\$_GET['lang'] ?? 'en-US'),/" config/web.php
composer require --no-interaction --no-progress "automatio/yii2-automatio:1.0.0"
