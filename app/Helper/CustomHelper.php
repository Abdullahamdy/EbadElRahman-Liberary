<?php

namespace App\Helper;

function getRoutes()
{
    $all_permissions = ['product_categories', 'products', 'manufacturing-order', 'roles'];
    $displayName = ['الأصناف', 'المنتجات', 'أمر التصنيع', 'الأدوار'];
    $icon = ['fas fa-tags', 'fas fa-box', 'fas fa-file-archive', 'fas fa-user-shield'];
    $ordaring = ['19', '20', '21', '22'];
    $sidebarLink = ['1', '2', '3', '4'];

    return [
        'all_permissions' => $all_permissions,
        'displayName' => $displayName,
        'icon' => $icon,
        'ordaring' => $ordaring,
        'sidebarLink' => $sidebarLink,
    ];
}
