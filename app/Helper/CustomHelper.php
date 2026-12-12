<?php

namespace App\Helper;

function getRoutes()
{
    $all_permissions =  ['manufacturing-order','products'];
    $displayName =  ['أمر التصنيع','المنتجات'];
    $icon =  ['fas fa-file-archive', 'fas fa-box']; 
    $ordaring =  ['20','21'];
    $sidebarLink =  ['1','2'];

    return [
        'all_permissions' => $all_permissions,
        'displayName' => $displayName,
        'icon' => $icon,
        'ordaring' => $ordaring,
        'sidebarLink' => $sidebarLink
    ];
}
