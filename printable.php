<?php
include_once('helpers/item_card_from_id.php');
include_once('helpers/character_card_from_id.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Printable cards</title>
    <link rel="stylesheet" href="styles/print-ready.css">
</head>
<body>
    <button id="toggle-backs" class="hide-on-print">Reverse cards</button>
    <button id="print" class="hide-on-print">Print</button>
    <div class="container">
        <?php
        foreach (json_decode($_POST['items'], true) as $itemId) {
            itemCard($itemId);
        }

        foreach (json_decode($_POST['characters'], true) as $characterId) {
            characterCard($characterId);
        }
        ?>
    </div>
    <script>
        document.querySelector('#toggle-backs').addEventListener('click', () => {
            document.querySelector('.container').classList.toggle('card-backs');
        });

        document.querySelector('#print').addEventListener('click', () => {
            window.print();
        });

        window.print();
    </script>
</body>
</html>