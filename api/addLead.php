<?php

function getDomain(): string
{

    $origin = $_SERVER["HTTP_ORIGIN"] ?? null;
    if ($origin) return $origin;

    $referer = $_SERVER["HTTP_REFERER"] ?? null;
    if ($referer) return $referer;

    $host = $_SERVER["HTTP_HOST"] ?? $_SERVER["SERVER_NAME"] ?? null;
    if ($host) return preg_replace("/:\d+$/", "", trim($host));

    return "Empty domain";
}

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstName = htmlspecialchars($_POST["firstName"] ?? "");
    $lastName = htmlspecialchars($_POST["lastName"] ?? "");
    $phone = htmlspecialchars($_POST["phone"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");

    $clientIp = $_SERVER["REMOTE_ADDR"];
    $token = "ba67df6a-a17c-476f-8e95-bcdb75ed3958";

    if ($firstName && $lastName && $phone && $email) {
        $data = [
            "firstName" => $firstName,
            "lastName" => $lastName,
            "phone" => $phone,
            "email" => $email,
            "box_id" => 28,
            "offer_id" => 5,
            "countryCode" => "GB",
            "language" => "en",
            "password" => "qwerty12",
            "ip" => $clientIp,
            "landingUrl" => getDomain()
        ];

        $ch = curl_init("https://crm.belmar.pro/api/v1/addlead");

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json", "token:$token"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
    } else {
        echo "<p style='color:red;'>Fill in all fields!</p>";
    }
} else {
    echo "Form not sent.";
}
?>