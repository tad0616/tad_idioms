<{$toolbar|default:''}>

<h2 class="visually-hidden"><{$smarty.const._MD_TADIDIOMS_TITLE}></h2>

<form action="index.php" method="post" class="mb-3">
    <div class="input-group">
        <label for="tad_idioms_keyword" class="input-group-text"><{$smarty.const._MD_TADIDIOMS_SEARCH}><{$smarty.const._TAD_FOR}></label>
        <input type="text" id="tad_idioms_keyword" name="keyword" class="form-control" value="<{$keyword|default:''|escape}>" placeholder="<{$smarty.const._MD_TADIDIOMS_SEARCH}>">
        <button type="submit" class="btn btn-primary"><{$smarty.const._MD_TADIDIOMS_SEARCH}></button>
    </div>
</form>

<{foreach from=$all_content|default:[] item=idioms}>
    <div id="<{$idioms.name|escape}>"></div>
    <div class="alert alert-info" <{if $idioms.current|default:false}>style="background-color:#FFFF80;color:#1a1a1a;border:2px solid #594300;"<{/if}>>
        <table role="presentation" style="width:auto;">
            <tr>
                <td><{$idioms.sn|escape}>.</td>
                <{$idioms.main}>
            </tr>
        </table>
        <div style="margin:10px 0 10px 35px;"><{$idioms.mean|escape}></div>
    </div>
<{/foreach}>

<{if $smarty.session.tad_idioms_adm|default:false}>
    <div class="bar">
        <a href="admin/main.php?op=tad_idioms_form" class="btn btn-info"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
    </div>
<{/if}>

<{$bar|default:''}>