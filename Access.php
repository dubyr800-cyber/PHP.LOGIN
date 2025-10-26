<?php

$xorKey1 = 'JwmkgKMijgYVqZhCvkSdFIXsFyiMjMKx';
$xorKey2 = 'skzQHiqNZxypwtOVAzfCOhXqIassjeNZ';
$xorKey3 = 'aNCBAKMawlpLiecoIvtqjszURJuethey';
$xorKey4 = 'ZyQpMdNsRgVxUcTlKbEjWiHoArTyPlMn';
$xorKey5 = 'XcVeTbYnUiOkLmJhGfDsAzQwErTyUiOp';

function GetInforDeviveID($device_id) {
    $lawFile = 'File/user.json';
    $lawData = file_get_contents($lawFile);
    $laws = json_decode($lawData, true) ?? [];
    
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $api_key = "a9848289094dc0647496ccf843aacee022fed98c8a2fe7bd41441c4e07280901";
    $url = "https://proxycheck.io/v2/$ip_address?key=$api_key&vpn=1&asn=1";

    $response = @file_get_contents($url);
    if ($response === false) {
        exitAlert("⚠");
    }
}


?>