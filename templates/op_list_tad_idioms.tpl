<table class="table table-striped table-bordered table-hover">
    <caption class="visually-hidden"><{$smarty.const._MA_TADIDIOMS_FORM}></caption>
    <thead>
        <tr>
            <th scope="col"><{$smarty.const._MA_TADIDIOMS_SN}></th>
            <th scope="col"><{$smarty.const._MA_TADIDIOMS_TITLE}></th>
            <th scope="col"><{$smarty.const._MA_TADIDIOMS_JUIN}></th>
            <th scope="col"><{$smarty.const._MA_TADIDIOMS_SHOW_TIMES}></th>
            <th scope="col"><{$smarty.const._MA_TADIDIOMS_SEARCH_TIMES}></th>
            <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
    </thead>
    <tbody>
    <{foreach from=$all_content|default:[] item=idioms}>
        <tr>
            <td><{$idioms.sn|escape}></td>
            <td><{$idioms.title|escape}></td>
            <td><{$idioms.juin|escape}></td>
            <td><{$idioms.show_times|escape}></td>
            <td><{$idioms.search_times|escape}></td>
            <td>
                <a href="main.php?op=tad_idioms_form&amp;sn=<{$idioms.sn|escape:'url'}>" class="btn btn-sm btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>「<{$idioms.title|escape}>」"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                <button type="button" onclick="delete_tad_idioms_func(<{$idioms.sn|escape}>);" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}>「<{$idioms.title|escape}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
            </td>
        </tr>
    <{/foreach}>
    </tbody>
</table>
<div class="bar">
    <a href="main.php?op=tad_idioms_form" class="btn btn-info"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
</div>
<{$bar|default:''}>