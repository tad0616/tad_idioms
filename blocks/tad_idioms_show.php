<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;
//區塊主函式 (成語隨時背(tad_idioms_show))
function tad_idioms_show($options)
{
    global $xoopsDB;
    $num = empty($options[0]) ? 1 : max(1, (int) $options[0]);
    $show_juin = isset($options[1]) ? (int) $options[1] : 1;
    $show_mean = isset($options[2]) ? (int) $options[2] : 1;
    // 相容舊版 5 欄設定（options[3] 原為已移除的語音開關，options[4] 才是排序模式）
    $mode_raw = $options[3] ?? 'random';
    if (!in_array($mode_raw, ['day', 'random'], true) && isset($options[4])) {
        $mode_raw = $options[4];
    }
    $mode = ('day' === $mode_raw) ? 'day' : 'random';

    if ('day' === $mode) {
        $day = (int) date('z');
        $start = $day % 200;
        $by = 'ORDER BY `sn` ASC LIMIT ?, ?';
        $params = [$start, $num];
    } else {
        $by = 'ORDER BY RAND() LIMIT 0, ?';
        $params = [$num];
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_idioms') . "` {$by}";
    $result = Utility::query($sql, str_repeat('i', count($params)), $params);

    $block = [
        'no_juin' => (0 === $show_juin),
        'title' => '',
        'g2p' => 1,
        'show_sn' => 0,
        'main' => [],
        'mean' => '',
    ];
    $g2p = 1;
    $show_sn = 0;
    $main = [];
    $mean = '';
    $sound = [_MB_TADIDIOMS_2, _MB_TADIDIOMS_3, _MB_TADIDIOMS_4, _MB_TADIDIOMS_5];

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $sn = (int) ($all['sn'] ?? 0);
        $title = (string) ($all['title'] ?? '');
        $juin_str = (string) ($all['juin'] ?? '');
        $row_mean = (string) ($all['mean'] ?? '');

        if (0 === $show_sn) {
            $g2p = max(1, (int) ceil($sn / 20));
            $show_sn = $sn;
        }

        if (0 === $show_juin) {
            $block['no_juin'] = true;
            $block['title'] = $title;
        } else {
            $block['no_juin'] = false;
            $ji = explode(' ', $juin_str);
            $main = [];
            $i = 0;
            foreach ($ji as $n => $juin_item) {
                $sud = mb_substr($juin_item, -1, 1, 'UTF-8');
                if (in_array($sud, $sound, true)) {
                    $juin_body = mb_substr($juin_item, 0, -1, 'UTF-8');
                } else {
                    $juin_body = $juin_item;
                    $sud = '';
                }
                $lh = mb_strlen($juin_body, 'UTF-8') > 2 ? 80 : 120;
                $txt = mb_substr($title, $n, 1, 'UTF-8');
                $main[$i]['txt'] = $txt;
                $main[$i]['lh'] = $lh;
                $main[$i]['juin'] = $juin_body;
                $main[$i]['sud'] = $sud;
                ++$i;
            }
        }

        $mean = (1 === $show_mean) ? $row_mean : '';
    }

    $block['g2p'] = $g2p;
    $block['show_sn'] = $show_sn;
    $block['main'] = $main;
    $block['mean'] = $mean;

    return $block;
}

//區塊編輯函式
function tad_idioms_show_edit($options)
{
    $opt0 = max(1, (int) ($options[0] ?? 1));
    $opt1 = isset($options[1]) ? (int) $options[1] : 1;
    $opt2 = isset($options[2]) ? (int) $options[2] : 1;
    $opt3 = $options[3] ?? 'random';
    if (!in_array($opt3, ['day', 'random'], true) && isset($options[4])) {
        $opt3 = $options[4];
    }

    $chked1_0 = (0 === $opt1) ? 'checked' : '';
    $chked1_1 = (1 === $opt1) ? 'checked' : '';
    $chked2_0 = (0 === $opt2) ? 'checked' : '';
    $chked2_1 = (1 === $opt2) ? 'checked' : '';
    $chked3_day = ('day' === $opt3) ? 'checked' : '';
    $chked3_random = ('day' !== $opt3) ? 'checked' : '';

    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label' for='tad_idioms_opt0'>" . _MB_TADIDIOMS_TADIDIOMS_SHOW_EDIT_BITEM0 . "</label>
            <div class='my-content'>
                <input type='number' min='1' class='my-input' id='tad_idioms_opt0' name='options[0]' value='{$opt0}' size='6'>
            </div>
        </li>
        <li class='my-row'>
            <span class='my-label' id='tad_idioms_opt1_label'>" . _MB_TADIDIOMS_TADIDIOMS_SHOW_EDIT_BITEM1 . "</span>
            <div class='my-content' role='radiogroup' aria-labelledby='tad_idioms_opt1_label'>
                <label class='me-2'><input type='radio' {$chked1_1} name='options[1]' value='1'> " . _YES . "</label>
                <label><input type='radio' {$chked1_0} name='options[1]' value='0'> " . _NO . "</label>
            </div>
        </li>
        <li class='my-row'>
            <span class='my-label' id='tad_idioms_opt2_label'>" . _MB_TADIDIOMS_TADIDIOMS_SHOW_EDIT_BITEM2 . "</span>
            <div class='my-content' role='radiogroup' aria-labelledby='tad_idioms_opt2_label'>
                <label class='me-2'><input type='radio' {$chked2_1} name='options[2]' value='1'> " . _YES . "</label>
                <label><input type='radio' {$chked2_0} name='options[2]' value='0'> " . _NO . "</label>
            </div>
        </li>
        <li class='my-row'>
            <span class='my-label' id='tad_idioms_opt3_label'>" . _MB_TADIDIOMS_TADIDIOMS_SHOW_EDIT_BITEM4 . "</span>
            <div class='my-content' role='radiogroup' aria-labelledby='tad_idioms_opt3_label'>
                <label class='me-2'><input type='radio' {$chked3_day} name='options[3]' value='day'> " . _MB_TADIDIOMS_BITEM4_BY_DAY . "</label>
                <label><input type='radio' {$chked3_random} name='options[3]' value='random'> " . _MB_TADIDIOMS_BITEM4_BY_RANDOM . '</label>
            </div>
        </li>
    </ol>';

    return $form;
}
