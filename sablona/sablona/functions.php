<?php

function zobrazBannery() {
    $json = file_get_contents('banners.json');
    $data = json_decode($json, true);

    foreach ($data['bannery'] as $banner) {
        echo '
        <div class="slide fade">
            <a href="'.$banner['url'].'">
                <img src="'.$banner['obrazok'].'">
                <div class="slide-text">
                    '.$banner['nadpis'].'
                </div>
            </a>
        </div>
        ';
    }
}