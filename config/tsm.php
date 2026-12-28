<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SFTP trigger token
    |--------------------------------------------------------------------------
    |
    | Geheim voor JSON-bestanden in storage/app/tsm-triggers/ (upload via SFTP).
    | Zonder geldige token worden triggers niet uitgevoerd.
    |
    */

    'sftp_trigger_token' => env('TSM_SFTP_TRIGGER_TOKEN'),

];