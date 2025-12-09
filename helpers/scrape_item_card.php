<?php

$db = new mysqli('localhost', 'root', '', 'genshin_card_game');
$url = $_POST['url'];

include_once('../deps/simple_html_dom.php');
include_once('download_image_from_url.php');

function getCostInfo(simple_html_dom_node $node): array
{
    return [
        'type' => trim(strtolower($node->getAttribute('title'))),
        'cost' => trim($node->plaintext)
    ];
}

$html = file_get_html($url);
$name = str_replace("'", "\'", trim($html->find('h1', 0)->plaintext));

// Checking if item already exists
if ($db->query("SELECT id FROM items WHERE name = '$name'")->num_rows > 0) {
    die ("Item already exists in the database.");
}

if (!is_null($html->find('[data-source="type"] > .pi-data-value > a', 1))) {
    $type = trim($html->find('[data-source="type"] > .pi-data-value > a', 1)->plaintext);
} else {
    $type = trim($html->find('[data-source="type"] > .pi-data-value > a', 0)->plaintext);
}
$itemImg = trim(substr(
    $html->find('.pi-image-thumbnail', 0)->getAttribute('src'),
    0,
    strpos($html->find('.pi-image-thumbnail', 0)->getAttribute('src'), '.png') + 4
));
$effect = preg_replace('/<img[^>]*>/i', '',
    str_replace("'", "\'", trim($html->find('[data-source="effect"] > .pi-data-value', 0)->innertext)));
$costs = array_map('getCostInfo', $html->find('.portable-infobox .tcg-cost'));

$usages = 'null';
if (!is_null($html->find('[data-source="usage"]', 0))) {
    $usages = trim($html->find('[data-source="usage"] > .pi-data-value', 0)->plaintext);
}

// Downloading image
downloadImageFromUrl($itemImg, 'item-cards');
$itemImg = getNameFromUrl($itemImg);

// Saving to the database
$db->query("
    INSERT INTO `items`(`name`, `type`, `effect`, `img_url`, `usages`)
    VALUES ('$name', '$type', '$effect', '$itemImg', $usages);
");

$itemId = $db->query("SELECT id FROM items WHERE name = '$name'")->fetch_row()[0];

foreach ($costs as $cost) {
    $type = $cost['type'];
    $value = $cost['cost'];

    $typeId = $db->query("SELECT id FROM elements WHERE name = '$type'")->fetch_row()[0];

    $db->query("
            INSERT INTO `item_costs`(`element_id`, `item_id`, `value`) VALUES ($typeId, $itemId, $value);
        ");
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SUCCESS</title>
</head>
<body>
    Scraped successfully!
</body>
</html>
