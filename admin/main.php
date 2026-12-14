<?php
use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
$xoopsOption['template_main'] = 'tad_idioms_admin.tpl';
require_once __DIR__ . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$sn = Request::getInt('sn');

switch ($op) {

    //新增資料
    case 'insert_tad_idioms':
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('main.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM);
        }
        $sn = insert_tad_idioms();
        header("location: main.php?sn={$sn}");
        exit;

    //更新資料
    case 'update_tad_idioms':
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('main.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM);
        }
        update_tad_idioms($sn);
        header('location: main.php');
        exit;

    //輸入表格
    case 'tad_idioms_form':
        tad_idioms_form($sn);
        break;

    //刪除資料
    case 'delete_tad_idioms':
        if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('main.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM);
        }
        delete_tad_idioms($sn);
        header('location: main.php');
        exit;

    //預設動作
    default:
        list_tad_idioms();
        $op = 'list_tad_idioms';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
require_once __DIR__ . '/footer.php';

/*-----------function區--------------*/
//tad_idioms編輯表單
function tad_idioms_form($sn = '')
{
    global $xoopsTpl;

    $DBV = !empty($sn) ? get_tad_idioms($sn) : [];

    //預設值設定

    //設定「sn」欄位預設值
    $sn = (!isset($DBV['sn'])) ? $sn : $DBV['sn'];

    //設定「title」欄位預設值
    $title = (!isset($DBV['title'])) ? '' : $DBV['title'];

    //設定「juin」欄位預設值
    $juin = (!isset($DBV['juin'])) ? '' : $DBV['juin'];

    //設定「mean」欄位預設值
    $mean = (!isset($DBV['mean'])) ? '' : $DBV['mean'];

    $op = (empty($sn)) ? 'insert_tad_idioms' : 'update_tad_idioms';

    $FormValidator = new FormValidator("#myForm", true);
    $FormValidator->render();

    $xoopsTpl->assign('op', 'tad_idioms_form');
    $xoopsTpl->assign('next_op', $op);
    $xoopsTpl->assign('mean', $mean);
    $xoopsTpl->assign('juin', $juin);
    $xoopsTpl->assign('title', $title);
    $xoopsTpl->assign('sn', $sn);
    $xoopsTpl->assign('token_form', $GLOBALS['xoopsSecurity']->getTokenHTML());
}

//新增tad_idioms計數器
function add_tad_idioms_counter($sn = '')
{
    global $xoopsDB;
    $sql = 'UPDATE ' . $xoopsDB->prefix('tad_idioms') . '
    SET `search_times` = `search_times` + 1
    WHERE `sn` = ?';
    Utility::query($sql, 'i', [$sn]) or Utility::web_error($sql, __FILE__, __LINE__);

}

//新增資料到tad_idioms中
function insert_tad_idioms()
{
    global $xoopsDB;

    $title = trim(Request::getString('title', '', 'POST'));
    $juin = trim(Request::getString('juin', '', 'POST'));
    $mean = trim(Request::getString('mean', '', 'POST'));
    $cate = trim(Request::getString('cate', '', 'POST'));

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_idioms') . '`
    (`title`, `juin`, `mean`, `show_times`, `search_times`, `cate`)
    VALUES (?, ?, ?, 0, 0, ?)';
    Utility::query($sql, 'ssss', [$title, $juin, $mean, $cate]);

    //取得最後新增資料的流水編號
    $sn = $xoopsDB->getInsertId();

    return $sn;
}

//更新tad_idioms某一筆資料
function update_tad_idioms($sn = '')
{
    global $xoopsDB;

    $sn = (int) $sn;
    if ($sn <= 0) {
        return 0;
    }

    $title = trim(Request::getString('title', '', 'POST'));
    $juin = trim(Request::getString('juin', '', 'POST'));
    $mean = trim(Request::getString('mean', '', 'POST'));
    $cate = trim(Request::getString('cate', '', 'POST'));

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_idioms') . '` SET
    `title` = ?,
    `juin` = ?,
    `mean` = ?,
    `cate` = ?
    WHERE `sn` = ?';
    Utility::query($sql, 'ssssi', [$title, $juin, $mean, $cate, $sn]);

    return $sn;
}

//列出所有tad_idioms資料
function list_tad_idioms()
{
    global $xoopsDB, $xoopsTpl;

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_idioms') . '` ORDER BY `sn` ASC';
    $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $all_content[$i]['sn'] = (int) ($all['sn'] ?? 0);
        $all_content[$i]['title'] = (string) ($all['title'] ?? '');
        $all_content[$i]['juin'] = (string) ($all['juin'] ?? '');
        $all_content[$i]['show_times'] = (int) ($all['show_times'] ?? 0);
        $all_content[$i]['search_times'] = (int) ($all['search_times'] ?? 0);
        $all_content[$i]['cate'] = (string) ($all['cate'] ?? '');
        ++$i;
    }

    BootstrapTable::render(false, false, true);

    $item_count = count($all_content);
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('item_count', $item_count);
    $xoopsTpl->assign('item_count_label', sprintf(_MD_TADIDIOMS_TOTAL_COUNT, $item_count));

    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $SweetAlert2->render('delete_tad_idioms_func', 'main.php', [
        'op' => 'delete_tad_idioms',
        'XOOPS_TOKEN_REQUEST' => $GLOBALS['xoopsSecurity']->createToken(),
        'sn',
    ]);
}

//以流水號取得某筆tad_idioms資料
function get_tad_idioms($sn = '')
{
    global $xoopsDB;
    $sn = (int) $sn;
    if ($sn <= 0) {
        return [];
    }
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_idioms') . '` WHERE `sn`=?';
    $result = Utility::query($sql, 'i', [$sn]);

    $data = $xoopsDB->fetchArray($result);

    return is_array($data) ? $data : [];
}

//刪除tad_idioms某筆資料資料
function delete_tad_idioms($sn = '')
{
    global $xoopsDB;
    $sn = (int) $sn;
    if ($sn <= 0) {
        return;
    }
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_idioms') . '` WHERE `sn` =?';
    Utility::query($sql, 'i', [$sn]);

}
