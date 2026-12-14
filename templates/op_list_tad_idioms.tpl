<div class="idiom-admin-header">
    <div>
        <h2 id="tad-idioms-admin-heading" class="idiom-admin-title"><{$smarty.const._MA_TADIDIOMS_FORM}></h2>
        <p class="idiom-admin-desc"><{$smarty.const._MA_TADIDIOMS_LIST_DESC}></p>
    </div>
    <div class="idiom-admin-actions">
        <span class="idiom-count-badge" role="status" aria-live="polite"><{$item_count_label|default:''|escape}></span>
        <a href="main.php?op=tad_idioms_form" class="btn btn-mod-primary"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
    </div>
</div>

<div tabindex="0" role="region" aria-labelledby="tad-idioms-admin-heading" class="idiom-table-region">
    <table class="table table-hover idiom-admin-table"
        data-toggle="table"
        data-pagination="true"
        data-page-size="20"
        data-page-list="[10, 20, 50, 100, All]"
        data-search="true"
        data-mobile-responsive="true"
        data-sticky-header="true">
        <caption class="visually-hidden"><{$smarty.const._MA_TADIDIOMS_FORM}></caption>
        <thead>
            <tr>
                <th scope="col" data-sortable="true" data-width="80"><{$smarty.const._MA_TADIDIOMS_SN}></th>
                <th scope="col" data-sortable="true"><{$smarty.const._MA_TADIDIOMS_TITLE}></th>
                <th scope="col" data-sortable="false"><{$smarty.const._MA_TADIDIOMS_JUIN}></th>
                <th scope="col" data-sortable="true" data-width="110"><{$smarty.const._MA_TADIDIOMS_SHOW_TIMES}></th>
                <th scope="col" data-sortable="true" data-width="120"><{$smarty.const._MA_TADIDIOMS_SEARCH_TIMES}></th>
                <th scope="col" data-sortable="false" data-width="210"><{$smarty.const._TAD_FUNCTION}></th>
            </tr>
        </thead>
        <tbody>
        <{foreach from=$all_content|default:[] item=idioms}>
            <tr>
                <td><{$idioms.sn|escape}></td>
                <td class="fw-semibold"><{$idioms.title|escape}></td>
                <td><{$idioms.juin|escape}></td>
                <td><{$idioms.show_times|escape}></td>
                <td><{$idioms.search_times|escape}></td>
                <td>
                    <div class="idiom-row-actions">
                        <a href="main.php?op=tad_idioms_form&amp;sn=<{$idioms.sn|escape:'url'}>" class="btn btn-mod-warning" aria-label="<{$smarty.const._TAD_EDIT}>「<{$idioms.title|escape}>」"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                        <button type="button" onclick="delete_tad_idioms_func(<{$idioms.sn|escape}>);" class="btn btn-mod-danger" aria-label="<{$smarty.const._TAD_DEL}>「<{$idioms.title|escape}>」"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                    </div>
                </td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
</div>
