<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

function xoops_module_uninstall_tad_idioms(&$module)
{
    global $xoopsDB;
    $date = date('Ymd');
    $src = XOOPS_ROOT_PATH . '/uploads/tad_idioms';
    if (is_dir($src)) {
        rename($src, XOOPS_ROOT_PATH . "/uploads/tad_idioms_bak_{$date}");
    }

    return true;
}
