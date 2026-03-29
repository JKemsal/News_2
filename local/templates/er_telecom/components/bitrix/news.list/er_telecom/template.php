<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="article-card">
    <?php foreach ($arResult["ITEMS"] as $arItem): ?>
        <div class="article-card__title"><?= htmlspecialcharsbx($arItem['NAME']) ?></div>
        <div class="article-card__date">
            <?= FormatDate("j M Y", MakeTimeStamp($arItem['ACTIVE_FROM'])) ?>
        </div>
        <div class="article-card__content">
            <?php if (!empty($arItem['PREVIEW_PICTURE'])): ?>
                <div class="article-card__image sticky">
                    <img src="<?= $arItem['PREVIEW_PICTURE']['SRC'] ?>"
                         alt="<?= htmlspecialcharsbx($arItem['NAME']) ?>"
                         data-object-fit="cover"/>
                </div>
            <?php endif; ?>
            <div class="article-card__text">
                <div class="block-content" data-anim="anim-3">
                    <?= htmlspecialcharsbx($arItem['PREVIEW_TEXT']) ?>
                </div>
                <a class="article-card__button" href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                    Подробнее
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($arResult['NAV_STRING']): ?>
    <div class="news-pagination">
        <?= $arResult['NAV_STRING'] ?>
    </div>
<?php endif; ?>

