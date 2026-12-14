<table role="presentation" style="width:auto;margin:10px auto;font-family:<{$smarty.const._MB_TADIDIOMS_FONT|escape}>;">
    <tr>
        <{if $block.no_juin|default:false}>
            <td style="font-size:2.5em;"><{$block.title|default:''|escape}></td>
        <{else}>
            <{foreach from=$block.main|default:[] item=word}>
                <td style="vertical-align: middle; text-align:right;width:30px;height:30px;line-height:30px;">
                    <span style="font-size: 1.875em"><{$word.txt|escape}></span>
                </td>
                <td style="vertical-align:middle;text-align:left;font-size: 0.8em;width:12px;line-height:10px;">
                    <span style="font-size: 0.8em;width:12px;line-height:<{$word.lh|escape}>%;"><{$word.juin|escape}></span>
                </td>
                <td style="vertical-align: middle; text-align:left;width:10px;padding:0px;">
                    <span style="margin:0px;font-size: 0.8em;"><{if $word.sud !== ''}><{$word.sud|escape}><{else}>&nbsp;&nbsp;<{/if}></span>
                </td>
            <{/foreach}>
        <{/if}>
    </tr>
</table>

<{if $block.mean|default:false}>
    <div class="alert alert-info"><{$block.mean|escape}></div>
<{/if}>

<div class="text-end">
    <a href="<{$xoops_url}>/modules/tad_idioms/index.php?g2p=<{$block.g2p|default:1|escape:'url'}>&amp;show_sn=<{$block.show_sn|default:0|escape:'url'}>#<{$block.show_sn|default:0|escape}>" class="btn btn-sm btn-info">觀看完整成語資料</a>
</div>


<div class="clearfix"></div>
