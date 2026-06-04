<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetPageProperty("TITLE", "Title+++");
$APPLICATION->SetPageProperty("keywords", "Keywords+");
$APPLICATION->SetPageProperty("description", "Description+");
$APPLICATION->SetTitle("тест");
?>

Тестовая страница созданная через админ.панель<br>
<br>
<b>Текст</b><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>