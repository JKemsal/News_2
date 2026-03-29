<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php"); ?>

<div class="news-detail">
    <?php
    $APPLICATION->IncludeComponent(
        "bitrix:news.detail",
        "er_telecom",
        array(
            "IBLOCK_TYPE" => "news",
            "IBLOCK_ID" => 1,
            "ELEMENT_CODE" => $arResult["VARIABLES"]["ELEMENT_CODE"],
            "CHECK_DATES" => "Y",
            "FIELD_CODE" => array("NAME", "DETAIL_TEXT", "DETAIL_PICTURE", "ACTIVE_FROM"),
            "PROPERTY_CODE" => array(),
            "DISPLAY_NAME" => "Y",
            "DISPLAY_DATE" => "Y",
            "DISPLAY_PICTURE" => "Y",
            "DISPLAY_PREVIEW_TEXT" => "Y",
            "CACHE_TYPE" => "A",
            "CACHE_TIME" => 3600,
            "SET_TITLE" => "Y",
            "SET_BROWSER_TITLE" => "Y",
            "SET_META_KEYWORDS" => "Y",
            "SET_META_DESCRIPTION" => "Y",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
            "ADD_SECTIONS_CHAIN" => "Y",
            "ACTIVE_DATE_FORMAT" => "j F Y",
            "USE_PERMISSIONS" => "N",
            "GROUP_PERMISSIONS" => array(),
            "DISPLAY_TOP_PAGER" => "N",
            "DISPLAY_BOTTOM_PAGER" => "Y",
            "PAGER_TITLE" => "Страница",
            "PAGER_SHOW_ALL" => "N"
        ),
        false
    );
    ?>
    <div class="back-to-list">
        <a href="/">Вернуться к списку новостей</a>
    </div>
</div> 

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>
