<{$toolbar|default:''}>

<div class="mod-tad-idioms">
    <div class="idiom-header">
        <div class="idiom-header-main">
            <h2 class="idiom-page-title"><{$smarty.const._MD_TADIDIOMS_INDEX}></h2>
            <span class="idiom-count-badge" role="status" aria-live="polite"><{$total_label|default:''|escape}></span>
        </div>
        <{if $smarty.session.tad_idioms_adm|default:false}>
            <div class="idiom-header-actions">
                <a href="admin/main.php?op=tad_idioms_form" class="btn btn-mod-primary"><i class="fa fa-square-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
            </div>
        <{/if}>
    </div>

    <form action="index.php" method="post" class="idiom-search-panel">
        <div class="idiom-search-row">
            <label for="tad_idioms_keyword" class="idiom-search-label"><{$smarty.const._MD_TADIDIOMS_SEARCH}><{$smarty.const._TAD_FOR}></label>
            <div class="idiom-search-controls">
                <input type="text" id="tad_idioms_keyword" name="keyword" class="form-control idiom-search-input" value="<{$keyword|default:''|escape}>" placeholder="<{$smarty.const._MD_TADIDIOMS_SEARCH}>">
                <button type="submit" class="btn btn-mod-primary"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._MD_TADIDIOMS_SEARCH}></button>
                <{if $keyword|default:'' !== ''}>
                    <a href="index.php" class="btn btn-mod-outline"><i class="fa fa-rotate-left" aria-hidden="true"></i> <{$smarty.const._MD_TADIDIOMS_CLEAR}></a>
                <{/if}>
            </div>
        </div>
    </form>

    <{if $all_content|default:[]}>
        <div class="idiom-list">
            <{foreach from=$all_content item=idioms}>
                <div id="<{$idioms.name|escape}>" class="idiom-anchor"></div>
                <article class="idiom-card<{if $idioms.current|default:false}> idiom-card--current<{/if}>">
                    <div class="idiom-card-head">
                        <span class="idiom-sn-badge"><{$idioms.sn|escape}></span>
                        <div class="idiom-word-wrap">
                            <table role="presentation" class="idiom-word-table">
                                <tr>
                                    <{$idioms.main}>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <p class="idiom-mean"><{$idioms.mean|escape}></p>
                </article>
            <{/foreach}>
        </div>
    <{else}>
        <div class="idiom-empty-state" role="status">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <span><{$smarty.const._MD_TADIDIOMS_EMPTY}></span>
        </div>
    <{/if}>

    <div class="idiom-pagination">
        <{$bar|default:''}>
    </div>
</div>
