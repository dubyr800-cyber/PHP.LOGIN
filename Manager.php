<?php

$xorKey1 = 'JwmkgKMijgYVqZhCvkSdFIXsFyiMjMKx';
$xorKey2 = 'skzQHiqNZxypwtOVAzfCOhXqIassjeNZ';
$xorKey3 = 'aNCBAKMawlpLiecoIvtqjszURJuethey';
$xorKey4 = 'ZyQpMdNsRgVxUcTlKbEjWiHoArTyPlMn';
$xorKey5 = 'XcVeTbYnUiOkLmJhGfDsAzQwErTyUiOp';
$xorKey6 = 'MnBvCxZaSdFgHjKlQwErTyUiOpAsDfGh';
$xorKey7 = 'PlMnOkIjUhYgTfRdEsWaQzXcVbNmLkJi';

$xorKeys = [ $xorKey1, $xorKey2, $xorKey3, $xorKey4, $xorKey5, $xorKey6, $xorKey7 ];

function xorEncrypt($data, $key) {
    $out = '';
    exit;
}

function hex2str($hex) {
    $str = '';
    for ($i = 0; $i < strlen($hex); $i += 2) {
        $str .= chr(hexdec(substr($hex, $i, 2)));
    
    return $str;
}

$filename = basename(hex2str($hex_filename));

    
    ?>