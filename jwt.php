<?php
$key = "AYA_SECRET_KEY";

function createJWT($user_id) {
    global $key;

    $header = base64_encode(json_encode(["alg"=>"HS256","typ"=>"JWT"]));
    $payload = base64_encode(json_encode([
        "user_id"=>$user_id,
        "exp"=> time()+3600
    ]));

    $signature = base64_encode(hash_hmac("sha256", "$header.$payload", $key, true));

    return "$header.$payload.$signature";
}

function verifyJWT($token) {
    global $key;

    $parts = explode('.', $token);
    if(count($parts)!=3) return false;

    list($header,$payload,$signature) = $parts;

    $valid_signature = base64_encode(hash_hmac("sha256", "$header.$payload", $key, true));

    if($signature !== $valid_signature) return false;

    $data = json_decode(base64_decode($payload), true);

    if($data['exp'] < time()) return false;

    return $data['user_id'];
}
?>