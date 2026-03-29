<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<?php
// Определяем страницу для отображения
$componentPage = '';
if ($arParams['SEF_MODE'] === 'Y') {
    $componentPage = $arResult['VARIABLES']['SECTION_ID'] ? 'section' : 'index';
} else {
    $componentPage = isset($_REQUEST['ELEMENT_ID']) ? 'element' : 'index';
}
?>

<?php if ($componentPage === 'index'): ?>
    <?php $APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "",
        array(
            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
            "NEWS_COUNT" => $arParams["NEWS_COUNT"],
            "SORT_BY1" => $arParams["SORT_BY1"],
            "SORT_ORDER1" => $arParams["SORT_ORDER1"],
            "FIELD_CODE" => $arParams["FIELD_CODE"],
            "PROPERTY_CODE" => $arParams["PROPERTY_CODE"],
            "DETAIL_URL" => $arParams["DETAIL_URL"],
            "CACHE_TYPE" => $arParams["CACHE_TYPE"],
            "CACHE_TIME" => $arParams["CACHE_TIME"],
            "TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
            "DISPLAY_PANEL" => $arParams["DISPLAY_PANEL"],
            "SET_TITLE" => $arParams["SET_TITLE"],
            "SET_BROWSER_TITLE" => $arParams["SET_BROWSER_TITLE"],
            "SET_META_KEYWORDS" => $arParams["SET_META_KEYWORDS"],
            "SET_META_DESCRIPTION" => $arParams["SET_META_DESCRIPTION"],
            "INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
            "ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
            "ACTIVE_DATE_FORMAT" => $arParams["ACTIVE_DATE_FORMAT"],
            "MESSAGE_404" => $arParams["MESSAGE_404"],
            "SHOW_404" => $arParams["SHOW_404"],
            "FILE_404" => $arParams["FILE_404"]
        ),
        $component
    ); ?>
<?php endif; ?>


