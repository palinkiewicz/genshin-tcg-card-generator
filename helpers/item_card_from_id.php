<?php

function itemCard(int $id): void
{
    if (!isset($id)) {
        die("item_card_from_id: Item id not set");
    }

    $db = new mysqli('localhost', 'root', '', 'genshin_card_game');

    $item = $db->query("SELECT * FROM items WHERE id = $id")->fetch_assoc();
    $iName = $item['name'];
    $iType = $item['type'];
    $iEffect = $item['effect'];
    $iImg = $item['img_url'];
    $usages = '';
    if (!is_null($item['usages'])) {
        $usages = '<br><br><u>Usages:</u> ' . $item['usages'];
    }

    echo <<< ITEM_CARD
        <div class="card item-card" style="background-image: url('images/item-cards/$iImg')">
            <div class="basic-info">
                <div class="wrapper $iType">
                    <div class="title">$iName</div>
                    <div class="type">$iType</div>
                </div>
                <div class="costs">
    ITEM_CARD;

    $query = $db->query("SELECT * FROM item_costs WHERE item_id = $id");

    while ($cost = $query->fetch_assoc()) {
        $elementId = $cost['element_id'];
        $cElement = $db->query("SELECT name FROM elements WHERE id = $elementId")->fetch_row()[0];
        $value = $cost['value'];

        echo <<< COST
                    <div class="$cElement">$value</div>
        COST;
    }

    echo <<< ITEM_CARD
                </div>
            </div>
            <div class="effects">$iEffect$usages</div>
        </div>
    ITEM_CARD;

    $db->close();
}
