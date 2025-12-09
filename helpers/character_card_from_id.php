<?php

function characterCard(int $id): void
{
    if (!isset($id)) {
        die("character_card_from_id: Character id not set");
    }

    $db = new mysqli('localhost', 'root', '', 'genshin_card_game');

    $character = $db->query("SELECT * FROM characters WHERE id = $id")->fetch_assoc();
    $cName = $character['name'];
    $cHp = $character['hp'];
    $cImg = $character['img_url'];
    $cLsf = $character['lower_skill_fontsize'] ? 'lower-fontsize' : '';
    $cLst = $character['lower_skill_title_fontsize'] ? 'lower-title-fontsize' : '';
    $cLsm = $character['lower_skill_margins'] ? 'lower-margins' : '';

    $weapon = $db->query("SELECT w.id, w.name FROM weapons w INNER JOIN characters c ON c.weapon_id = w.id WHERE c.id = $id")->fetch_assoc();
    $wName = $weapon['name'];

    $element = $db->query("SELECT e.id, e.name FROM elements e INNER JOIN characters c ON c.element_id = e.id WHERE c.id = $id")->fetch_assoc();
    $eName = $element['name'];

    echo <<< CHARACTER_CARD
        <div class="card character-card"
             style="background-image: url('images/character-cards/$cImg')">
            <div class="health">$cHp</div>
            <div class="wrapper">
                <div class="title">$cName</div>
            </div>
            <div class="card-back-title">$cName</div>
        </div>
    CHARACTER_CARD;

    echo <<< CHARACTER_INFO_CARD
        <div class="card character-info-card $eName">
            <div class="header">
                <div class="sigil"></div>
                <div class="basic-info">
                    <div class="title">$cName</div>
                    <div class="weapon $wName">
                        <span>$wName</span>
                    </div>
                </div>
            </div>
            <div class="skills $cLsf $cLst $cLsm">
    CHARACTER_INFO_CARD;

    $query = $db->query("SELECT * FROM skills WHERE character_id = $id");

    while ($skill = $query->fetch_assoc()) {
        $sId = $skill['id'];
        $img = $skill['img_url'];
        $title = $skill['name'];
        $effect = $skill['effect'];

        echo <<< SKILL
                <div class="skill">
                    <div class="info">
                        <img src="images/skills/$img" alt="" class="icon">
                        <div class="title">$title</div>
                        <div class="costs">
        SKILL;

        $subquery = $db->query("SELECT * FROM skill_costs WHERE skill_id = $sId");

        while ($cost = $subquery->fetch_assoc()) {
            $elementId = $cost['element_id'];
            $cElement = $db->query("SELECT name FROM elements WHERE id = $elementId")->fetch_row()[0];
            $value = $cost['value'];

            echo <<< COST
                            <div class="$cElement">$value</div>
            COST;
        }

        echo <<< SKILL
                        </div>
                    </div>
                    <div class="effects">
                        $effect
                    </div>
                </div>
        SKILL;
    }

    echo <<< CHARACTER_INFO_CARD
            </div>
            <div class="card-back-title">$cName</div>
        </div>
    CHARACTER_INFO_CARD;

    $query = $db->query("SELECT * FROM additional_info WHERE character_id = $id");

    while ($additional = $query->fetch_assoc()) {
        $info = $additional['info'];

        echo <<< ADDITIONAL
            <div class="card character-info-card $eName additional">
                <div class="header">
                    <div class="basic-info">
                        <div class="title">$cName</div>
                    </div>
                </div>
                <div class="more-info">$info</div>
                <div class="card-back-title">$cName</div>
            </div>
        ADDITIONAL;
    }

    $db->close();
}