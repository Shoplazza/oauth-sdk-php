<?php
return[
    'clientID' => "YOUR_CLIENT_ID",
    'clientSecret'=>"YOUR_CLIENT_SECRET",
    'redirectURL'=>"https://your-app.example.com/oauth_sdk/redirect_uri/",
    'Scopes' => [
        "read_product", "write_product","read_shop","write_shop"
    ],
    'Endpoint'=>[
        "AuthURL"=>"/admin/oauth/authorize",
        "TokenURL"=>"/admin/oauth/token",
    ],
    "doMain" => "myshoplaza.com",
    "requestPath"=>"oauth_sdk/app_uri",
    "callbackPath"=>"oauth_sdk/redirect_uri",
    "funcRewrite" => true,

];
