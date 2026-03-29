<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);
?>
<body>
<div id="#panel"><?php $APPLICATION->ShowPanel();?></div>

<div class="article-card">
    <div class="article-card__title">ЭР-Телеком объявляет финансовые результаты за первое полугодие 2019 года</div>
    <div class="article-card__date">15 авг 2019</div>
    <div class="article-card__content">
        <div class="article-card__image sticky"><img 
                                                     src="images/1.1108519d.jpg" alt="" data-object-fit="cover"/>
        </div>
        <div class="article-card__text">
            <div class="block-content" data-anim="anim-3"><p>За первое полугодие 2019 года «ЭР-Телеком Холдинг» показал
                двузначное увеличение выручки – на 11%, по сравнению с аналогичным периодом прошлого года, что составило
                21 438 млн.руб. Прирост произошел в двух бизнес–сегментах – в B2B увеличение на 15%, а в B2C – на
                9%.</p>
                <p>Достигнутые результаты наглядно показывают, что развитие компании соответствует заявленной ранее
                    стратегии.Более подробную информацию можно найти в разделе «Инвесторам».</p></div>
            <a class="article-card__button" href="#">Назад к новостям</a></div>
    </div>

<div class="main-news-section">
    <h1>Последние новости</h1>
    <?php
    $APPLICATION->IncludeComponent(
        "bitrix:news.list",
        "er_telecom",
        array(
            "IBLOCK_TYPE" => "news",
            "IBLOCK_ID" => 1,
            "NEWS_COUNT" => 5,
            "SORT_BY1" => "ACTIVE_FROM",
            "SORT_ORDER1" => "DESC",
            "FIELD_CODE" => array("NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "ACTIVE_FROM"),
            "PROPERTY_CODE" => array(),
            "DETAIL_URL" => "/news/#ELEMENT_CODE#/",
            "CACHE_TYPE" => "A",
            "CACHE_TIME" => 3600,
            "TEMPLATE_THEME" => "blue",
            "DISPLAY_PANEL" => "Y",
            "SET_TITLE" => "Y",
            "SET_BROWSER_TITLE" => "Y",
            "SET_META_KEYWORDS" => "Y",
            "SET_META_DESCRIPTION" => "Y",
            "INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
            "ADD_SECTIONS_CHAIN" => "Y",
            "ACTIVE_DATE_FORMAT" => "j M Y",
            "MESSAGE_404" => "Новости не найдены",
            "SHOW_404" => "Y",
            "FILE_404" => ""
        ),
        false
    );
    ?>

</div>
</body>
</html>