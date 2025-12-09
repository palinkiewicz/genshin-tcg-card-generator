<?php
$db = new mysqli('localhost', 'root', '', 'genshin_card_game');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Genshin Card Generator</title>
    <link rel="stylesheet" href="styles/ui.css">
</head>
<body>
    <main>
        <section class="flex-vertical">
            <form target="_blank" method="post" action="helpers/scrape_item_card.php">
                <h2>Item Scraper</h2>
                <input type="text" name="url">
                <button>Scrape</button>
            </form>
            <form target="_blank" method="post" action="helpers/scrape_character_card.php">
                <h2>Character Scraper</h2>
                <input type="text" name="url">
                <button>Scrape</button>
            </form>
        </section>
        <section class="flex-vertical">
            <div class="db-list">
                <h2>Items in database</h2>
                <div class="controls">
                    <input type="text" class="search" placeholder="Search">
                    <button class="add-all">Add all</button>
                </div>
                <div class="scroll-list">
                    <?php
                    $query = $db->query("SELECT id, name, type FROM items");

                    while ($item = $query->fetch_assoc()) {
                        $id = $item['id'];
                        $name = $item['name'];
                        $type = $item['type'];

                        echo <<< ITEM
                            <div class="in-db" data-type="item" data-id="$id">
                                <span>$name ($type)</span>
                                <button class="add">Add to print</button>
                                <button class="remove">Remove</button>
                            </div>
                        ITEM;
                    }
                    ?>
                </div>
            </div>
            <div id="characters-in-db" class="db-list">
                <h2>Characters in database</h2>
                <div class="controls">
                    <input type="text" class="search" placeholder="Search">
                    <button class="add-all">Add all</button>
                </div>
                <div class="scroll-list">
                    <?php
                    $query = $db->query("SELECT id, name FROM characters");

                    while ($character = $query->fetch_assoc()) {
                        $id = $character['id'];
                        $name = $character['name'];

                        echo <<< CHARACTER
                            <div class="in-db" data-type="character" data-id="$id">
                                <span>$name</span>
                                <button class="add">Add to print</button>
                                <button class="remove">Remove</button>
                            </div>
                        CHARACTER;
                    }
                    ?>
                </div>
            </div>
        </section>
        <section class="flex-vertical">
            <div class="db-list to-print" data-type="item">
                <h2>Items to print</h2>
                <div class="scroll-list"></div>
            </div>
            <div class="db-list to-print" data-type="character">
                <h2>Characters to print</h2>
                <div class="scroll-list"></div>
            </div>
        </section>
        <aside>
            <button id="print">Get<br>printable<br>resources</button>
        </aside>
    </main>
    <div class="container">

    </div>
    <script>
        document.querySelectorAll('.search').forEach((searchbar) => {
            let timeoutId;

            searchbar.addEventListener('keydown', () => {
                if (timeoutId) clearTimeout(timeoutId);

                timeoutId = setTimeout(() => {
                    const toSearch = searchbar.value.trim().toLowerCase();

                    searchbar.parentElement.parentElement.querySelectorAll('.scroll-list > div').forEach((element) => {
                        if (toSearch === '' || element.querySelector('span').innerText.toLowerCase().includes(toSearch)) {
                            element.classList.remove('hidden');
                        } else {
                            element.classList.add('hidden');
                        }
                    });
                }, 250);
            });
        });

        document.querySelectorAll('.in-db').forEach((item) => {
            item.querySelector('.add').addEventListener('click', () => {
                const type = item.dataset.type;
                const clone = item.cloneNode(true);

                clone.addEventListener('click', () => {
                    clone.remove();
                });

                document.querySelector(`.to-print[data-type="${type}"] > .scroll-list`).append(clone);
            });
        });

        document.querySelector('#print').addEventListener('click', () => {
            function mapIds(element) {
                return element.dataset.id;
            }

            const items = JSON.stringify([...document.querySelectorAll('.to-print[data-type="item"] .in-db')].map(mapIds));
            const characters = JSON.stringify([...document.querySelectorAll('.to-print[data-type="character"] .in-db')].map(mapIds));

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'printable.php';
            form.target = '_blank';

            const itemsField = document.createElement("input");
            itemsField.type = 'hidden';
            itemsField.name = 'items';
            itemsField.value = items;
            form.appendChild(itemsField);

            const charactersField = document.createElement("input");
            charactersField.type = 'hidden';
            charactersField.name = 'characters';
            charactersField.value = characters;
            form.appendChild(charactersField);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        });

        document.querySelectorAll('form button').forEach((button) => {
            button.addEventListener('click', () => {
                setTimeout(() => {
                    button.parentElement.querySelector('input').value = '';
                }, 100);
            });
        });

        document.querySelectorAll('.add-all').forEach((button) => {
            button.addEventListener('click', () => {
                button.parentElement.parentElement.querySelectorAll('.in-db > .add').forEach((add) => {
                    add.click();
                })
            });
        });
    </script>
</body>
</html>
<?php
$db->close();