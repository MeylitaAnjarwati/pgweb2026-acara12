<?php
    header('Content-Type: application/json; charset=utf-8');
    $url = "http://localhost:8080/geoserver/pgwebb/ows?service=WFS&version=1.0.0&request=GetFeature&typeName=pgwebb:penduduk&outputFormat=application/json";

    $response = @file_get_contents($url);

    if ($response === false) {
        http_response_code(502);
        echo json_encode([
            "status" => "error",
            "message" => "Gagal mengambil data WFS dari GeoServer. Pastikan GeoServer aktif dan WFS pada layer pgwebb:penduduk diizinkan."
        ]);
        exit;
    }

    echo $response;
?>