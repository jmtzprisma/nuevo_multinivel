<?php
namespace PHPSTORM_META {
    registerArgumentsSet('loadLibraryArguments',
                         'calendar' |
                         'migration' |
                         'cart' |
                         'email' |
                         'encrypt' |
                         'encryption' |
                         'upload' |
                         'form_validation' |
                         'ftp' |
                         'image_lib' |
                         'javascript' |
                         'migration' |
                         'pagination' |
                         'parser' |
                         'session' |
                         'table' |
                         'trackback' |
                         'typography' |
                         'unit_test' |
                         'user_agent' |
                         'xmlrpc' |
                         'xmlrpcs' |
                         'zip'
    );

    expectedArguments(
        \CI_Loader::library(),
        0,
        argumentsSet('loadLibraryArguments')
    );
}