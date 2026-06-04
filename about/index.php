<?php
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('О нас');
$APPLICATION->SetPageProperty('TITLE', 'О нас | We Coders');

$APPLICATION->SetPageProperty("keywords", "О нас, о компании, we coders, сайты");
$APPLICATION->SetPageProperty("description", "О нашей компании");

?> 
<?= 'DESCRIPTION = ' . $APPLICATION->GetPageProperty('description'); ?>
    <p>О нас Текст</p>
<?
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
?>