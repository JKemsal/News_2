<?php
return array(
    array(
        "CONDITION" => "#^/news/([^/]+)/?#",
        "RULE" => "ELEMENT_CODE=$1",
        "ID" => "bitrix:news.detail",
        "PATH" => "/news/detail.php",
    ),
    array(
        "CONDITION" => "#^/news/#",
        "RULE" => "",
        "ID" => "bitrix:news",
        "PATH" => "/index.php",
    )
);
?>
