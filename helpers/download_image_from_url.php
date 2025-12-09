<?php
function getNameFromUrl(string $url): string
{
    return str_replace(' ', '', str_replace('%', '' , substr($url, strrpos($url, '/') + 1)));
}

function downloadImageFromUrl(string $url, string $folder): void
{
    $imgName = getNameFromUrl($url);
    if (!file_exists($_SERVER['DOCUMENT_ROOT'] . "/genshin-card-generator/images/$folder/$imgName")) {
        file_put_contents($_SERVER['DOCUMENT_ROOT'] . "/genshin-card-generator/images/$folder/$imgName", file_get_contents($url));
    }
}
