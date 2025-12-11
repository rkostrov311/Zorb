<?php
$contacts = get_field('global', 'option')
?>

<section class="map">
    <div class="map__view">
        <iframe loading="lazy" src="https://maps.google.com/maps?q=56.950375%2C%2024.211204&amp;t=m&amp;z=15&amp;output=embed&amp;iwloc=near" title="56.950375, 24.211204" aria-label="56.950375, 24.211204"></iframe>
    </div>
    <div class="section_in">
        <div class="map_main">
            <ul class="map__list">
                <li class="map_item">
                    <div class="map__title"><?php echo $contacts['transfers']['zagolovok'];?></div>
                    <div class="map__txt"><?php echo $contacts['transfers']['opisanie'];?></div>
                </li>
                <li class="map_item">
                    <div class="map__title"><?php echo $contacts['address']['zagolovok'];?></div>
                    <div class="map__txt"><?php echo $contacts['address']['opisanie'];?></div>
                </li>
                <li class="map_item">
                    <div class="map__title"><?= pll__('У вас все еще есть вопросы?')?></div>
                    <div class="map__txt"><?php echo $contacts['phone'];?></div>
                </li>
            </ul>
        </div>
    </div>
</section>