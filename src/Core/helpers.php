<?php
// Fonctions globales utilisables dans les vues

if (!function_exists('__t')) {
    function __t(string $key, array $params = []): string
    {
        return \App\Core\I18n::t($key, $params);
    }
}

?>