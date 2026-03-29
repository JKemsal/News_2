<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php if ($arResult["ITEM"]): ?>
    <article class="news-detail-article">
        <h1><?= htmlspecialcharsbx($arResult["ITEM"]["NAME"]) ?></h1>
        <?php if ($arResult["ITEM"]["ACTIVE_FROM"]): ?>
            <time class="news-date" datetime="<?= $arResult["ITEM"]["ACTIVE_FROM"] ?>">
                <?= FormatDate("j F Y", MakeTimeStamp($arResult["ITEM"]["ACTIVE_FROM"])) ?>
            </time>
        <?php endif; ?>
        <?php if (!empty($arResult["ITEM"]["DETAIL_PICTURE"])): ?>
            <div class="news-detail-image">
                <img src="<?= $arResult["ITEM"]["DETAIL_PICTURE"]["SRC"] ?>"
                     alt="<?= htmlspecialcharsbx($arResult["ITEM"]["NAME"]) ?>"
             class="img-responsive"/>
            </div>
        <?php endif; ?>
        <div class="news-detail-content">
            <?= $arResult["ITEM"]["DETAIL_TEXT"] ?>
        </div>
    </article>
<?php else: ?>
    <p>Новость не найдена.</p>
<?php endif; ?>
