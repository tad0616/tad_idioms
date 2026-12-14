<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_idioms_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$show_sn = Request::getInt('show_sn');

switch ($op) {
    //預設動作
    default:
        list_tad_idioms($show_sn);
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$css_ver = @filemtime(__DIR__ . '/css/module.css') ?: time();
$xoTheme->addStylesheet("modules/tad_idioms/css/module.css?v={$css_ver}");
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------function區--------------*/

//列出所有tad_idioms資料
function list_tad_idioms($show_sn = '')
{
    global $xoopsDB, $xoopsTpl;

    $keyword = trim(Request::getString('keyword'));
    $andkeyword = '';
    $url_other = '';
    if ('' !== $keyword) {
        $escaped_keyword = $xoopsDB->escape(addcslashes($keyword, '%_\\'));
        $andkeyword = " WHERE `title` LIKE '%{$escaped_keyword}%' OR `mean` LIKE '%{$escaped_keyword}%'";
        $url_other = '&keyword=' . rawurlencode($keyword);
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_idioms') . "`{$andkeyword} ORDER BY `sn` ASC";

    //Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
    $PageBar = Utility::getPageBar($sql, 20, 10, '', $url_other);
    $bar = $PageBar['bar'];
    $sql = $PageBar['sql'];
    $total = $PageBar['total'];

    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i = 0;
    $sound = [_MD_TADIDIOMS_2, _MD_TADIDIOMS_3, _MD_TADIDIOMS_4, _MD_TADIDIOMS_5];
    $font = htmlspecialchars(_MD_TADIDIOMS_FONT, ENT_QUOTES, 'UTF-8');

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $sn = (int) ($all['sn'] ?? 0);
        $title = (string) ($all['title'] ?? '');
        $juin_str = (string) ($all['juin'] ?? '');
        $mean = (string) ($all['mean'] ?? '');

        $ji = explode(' ', $juin_str);
        $main = '';
        foreach ($ji as $n => $juin_item) {
            $sud = mb_substr($juin_item, -1, 1, 'UTF-8');
            if (in_array($sud, $sound, true)) {
                $juin_body = mb_substr($juin_item, 0, -1, 'UTF-8');
                $sud_html = htmlspecialchars($sud, ENT_QUOTES, 'UTF-8');
            } else {
                $juin_body = $juin_item;
                $sud_html = '&nbsp;&nbsp;';
            }
            $lh = mb_strlen($juin_body, 'UTF-8') > 2 ? 80 : 120;
            $txt = htmlspecialchars(mb_substr($title, $n, 1, 'UTF-8'), ENT_QUOTES, 'UTF-8');
            $juin_html = htmlspecialchars($juin_body, ENT_QUOTES, 'UTF-8');
            $main .= "
                <td style='font-size: 2rem;font-family:{$font};'>{$txt}</td>
                <td style='font-size: 0.6875rem;font-family:{$font};width:12px;line-height:{$lh}%;'>{$juin_html}</td>
                <td style='font-size: 0.6875rem;font-family:{$font};width:12px'>{$sud_html}</td>
                ";
        }

        $newsn = sprintf('%1$03d', $sn);

        $all_content[$i]['current'] = $sn == $show_sn ? 1 : 0;
        $all_content[$i]['name'] = $sn;
        $all_content[$i]['sn'] = $newsn;
        $all_content[$i]['main'] = $main;
        $all_content[$i]['mean'] = $mean;
        $all_content[$i]['title'] = $title;
        ++$i;
    }

    $xoopsTpl->assign('keyword', $keyword);
    $xoopsTpl->assign('total', (int) $total);
    $xoopsTpl->assign('total_label', sprintf(_MD_TADIDIOMS_TOTAL_COUNT, (int) $total));
    $xoopsTpl->assign('bar', $bar);
    $xoopsTpl->assign('all_content', $all_content);
}
