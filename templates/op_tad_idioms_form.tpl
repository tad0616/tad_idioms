<div class="idiom-admin-header">
    <div>
        <h2 class="idiom-admin-title"><{$smarty.const._MA_TADIDIOMS_FORM}></h2>
        <p class="idiom-admin-desc"><{$smarty.const._MA_TADIDIOMS_LIST_DESC}></p>
    </div>
    <div class="idiom-admin-actions">
        <a href="main.php" class="btn btn-mod-outline"><i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MA_TADIDIOMS_BACK_LIST}></a>
    </div>
</div>

<form action="main.php" method="post" id="myForm" enctype="multipart/form-data" class="idiom-form-panel">
    <div class="row mb-3 align-items-center">
        <label for="title" class="col-sm-2 col-form-label text-sm-end idiom-form-label">
            <{$smarty.const._MA_TADIDIOMS_TITLE}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="title" value="<{$title|default:''|escape}>" id="title" class="validate[required] form-control" placeholder="<{$smarty.const._MA_TADIDIOMS_TITLE}>" required aria-required="true">
        </div>
    </div>

    <div class="row mb-3 align-items-start">
        <label for="juin" class="col-sm-2 col-form-label text-sm-end idiom-form-label">
            <{$smarty.const._MA_TADIDIOMS_JUIN}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="juin" class="form-control" value="<{$juin|default:''|escape}>" id="juin" placeholder="<{$smarty.const._MA_TADIDIOMS_JUIN}>" aria-describedby="juin-help">
            <div id="juin-help" class="idiom-form-hint"><{$smarty.const._MA_TADIDIOMS_JUIN_HINT}></div>
        </div>
    </div>

    <div class="row mb-4 align-items-start">
        <label for="mean" class="col-sm-2 col-form-label text-sm-end idiom-form-label">
            <{$smarty.const._MA_TADIDIOMS_MEAN}>
        </label>
        <div class="col-sm-10">
            <textarea name="mean" class="form-control" id="mean" rows="4" placeholder="<{$smarty.const._MA_TADIDIOMS_MEAN}>"><{$mean|default:''|escape}></textarea>
        </div>
    </div>

    <div class="idiom-form-footer">
        <{$token_form|default:''}>
        <!--編號-->
        <input type="hidden" name="sn" value="<{$sn|default:''|escape}>">
        <input type="hidden" name="op" value="<{$next_op|default:''|escape}>">
        <button type="submit" class="btn btn-mod-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
        <a href="main.php" class="btn btn-mod-outline"><{$smarty.const._MA_TADIDIOMS_BACK_LIST}></a>
    </div>
</form>
