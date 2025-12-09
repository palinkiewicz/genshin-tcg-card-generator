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

function getSkill(int $rowNum): array
{
    global $html;

    $skillTable = $html->find('.wikitable.talent-table', 0);

    return [
        'img' => trim(substr(
            $skillTable->find('tr', $rowNum)->find('td img', 0)->getAttribute('data-src'),
            0,
            strpos($skillTable->find('tr', $rowNum)->find('td img', 0)->getAttribute('data-src'), '.png') + 4
        )),
        'title' => str_replace("'", "\'", trim($skillTable->find('tr', $rowNum)->find('td', 1)->plaintext)),
        'costs' => array_map('getCostInfo', $skillTable->find('tr', $rowNum)->find('.tcg-cost')),
        'effect' => preg_replace('/<img[^>]*>/i', '',
            str_replace("'", "\'", trim($skillTable->find('tr', $rowNum + 1)->find('td', 0)->innertext)))
    ];
}

// Collecting data
$html = file_get_html($url);
$name = str_replace("'", "\'", trim($html->find('h1', 0)->plaintext));

// Checking if character already exists
if ($db->query("SELECT id FROM characters WHERE name = '$name'")->num_rows > 0) {
    die ("Character already exists in the database.");
}

$hp = trim($html->find('.tcg-health', 0)->plaintext);
$element = trim(strtolower($html->find('[data-source="element"] > .pi-data-value > a', 0)->plaintext));
$weapon = trim(strtolower($html->find('[data-source="weapon"] > .pi-data-value > a', 0)->plaintext));
$characterImg = trim(substr(
    $html->find('.pi-image-thumbnail', 0)->getAttribute('src'),
    0,
    strpos($html->find('.pi-image-thumbnail', 0)->getAttribute('src'), '.png') + 4
));
$skills = [getSkill(1), getSkill(3), getSkill(5)];

// If some character has 4 or 5 skills, need to get that as well
if (!is_null($html->find('.wikitable.talent-table', 0)->find('tr', 8))) {
    $skills[] = getSkill(7);
}

if (!is_null($html->find('.wikitable.talent-table', 0)->find('tr', 10))) {
    $skills[] = getSkill(9);
}

// Downloading images
downloadImageFromUrl($characterImg, 'character-cards');
$characterImg = getNameFromUrl($characterImg);

foreach ($skills as &$skill) {
    downloadImageFromUrl($skill['img'], 'skills');
    $skill['img'] = getNameFromUrl($skill['img']);
}

// Saving to the database
$elementId = $db->query("SELECT id FROM elements WHERE name = '$element'")->fetch_row()[0];
$weaponId = $db->query("SELECT id FROM weapons WHERE name = '$weapon'")->fetch_row()[0];

$db->query("
    INSERT INTO `characters`(`name`, `scraped_from`, `hp`, `weapon_id`, `element_id`, `img_url`)
    VALUES ('$name', '$url', $hp, $weaponId, $elementId, '$characterImg');
");

$characterId = $db->query("SELECT id FROM characters WHERE name = '$name'")->fetch_row()[0];

foreach ($skills as $skill) {
    $sName = $skill['title'];
    $effect = $skill['effect'];
    $img = $skill['img'];

    $db->query("
        INSERT INTO `skills`(`name`, `effect`, `character_id`, `img_url`)
        VALUES ('$sName', '$effect', $characterId, '$img');
    ");

    $skillId = $db->query("SELECT id FROM skills WHERE name = '$sName' AND character_id = $characterId")->fetch_row()[0];

    foreach ($skill['costs'] as $cost) {
        $type = $cost['type'];
        $value = $cost['cost'];

        $typeId = $db->query("SELECT id FROM elements WHERE name = '$type'")->fetch_row()[0];

        $db->query("
            INSERT INTO `skill_costs`(`skill_id`, `element_id`, `value`) VALUES ($skillId, $typeId, $value);
        ");
    }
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
