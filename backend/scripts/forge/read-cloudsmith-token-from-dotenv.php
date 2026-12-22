<?php
/**
 * Lee el último CLOUDSMITH_READ_TOKEN no vacío de un .env (Forge / deploy).
 * Uso: php read-cloudsmith-token-from-dotenv.php /path/to/.env
 */
if ($argc < 2 || ! is_file($argv[1])) {
    exit(0);
}

$content = (string) file_get_contents($argv[1]);
if (! preg_match_all('/^\s*CLOUDSMITH_READ_TOKEN\s*=\s*(.*)$/m', $content, $matches)) {
    exit(0);
}

$values = $matches[1];
for ($index = count($values) - 1; $index >= 0; $index--) {
    $trimmed = trim((string) $values[$index], "\"' \r\n\t");
    if ($trimmed !== '') {
        echo $trimmed;

        exit(0);
    }
}