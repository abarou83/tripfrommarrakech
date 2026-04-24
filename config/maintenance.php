<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Token URL de contournement (mode maintenance)
    |--------------------------------------------------------------------------
    |
    | Si défini, prioritaire sur le token enregistré en admin.
    | Exemple d’URL : https://votresite.com/?bypass=VOTRE_TOKEN
    |
    */

    'bypass_token' => env('MAINTENANCE_BYPASS_TOKEN', ''),

];
