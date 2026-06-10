<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Новая страница");
?><?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "page",
		"AREA_FILE_SUFFIX" => "wwww",
		"EDIT_TEMPLATE" => ""
	)
);?><br>
 <br>
 <br>
 <br>
 <br>
<?$APPLICATION->IncludeComponent(
	"bitrix:main.include",
	"",
	Array(
		"AREA_FILE_SHOW" => "file",
		// "AREA_FILE_SUFFIX" => "www",
		"EDIT_TEMPLATE" => "",
		"PATH" => "/upload/tttt.php"
	)
);?><? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>