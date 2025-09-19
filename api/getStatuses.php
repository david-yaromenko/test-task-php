<?php

header("Content-Type: application/json");

$date_from = $_POST["date_from"] ?? null;
$date_to = $_POST["date_to"] ?? null;

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$token = "ba67df6a-a17c-476f-8e95-bcdb75ed3958";

if ($date_from === null && $date_to === null) {

    $data = [
        "date_from" => $data["date_from"] ?? null,
        "date_to" => $data["date_to"] ?? null,
        "page" => 0,
        "limit" => 5,
    ];

} else {

    $data = [
        "date_from" => $date_from ?? null,
        "date_to" => $date_to ?? null,
        "page" => 0,
        "limit" => 5,
    ];
}

$ch = curl_init("https://crm.belmar.pro/api/v1/getstatuses");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "token:$token"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($response, true);

echo json_encode($responseData["data"] ?? []);
