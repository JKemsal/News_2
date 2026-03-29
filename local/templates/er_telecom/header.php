<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<?php 
    use \Bitrix\Main\Page\Asset;
    $APPLICATION->ShowHead();
    ?>
    <title><?php $APPLICATION->ShowTitle();?></title>
    <?php
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/common.css");
    ?>
     <?php
    Asset::getInstance()->addString('<meta name="viewport" content="width=device-width, initial-scale=1">');
    ?>
    <link rel="shortcut icon" href="images/favicon.604825ed.ico" type="image/x-icon">
</head>