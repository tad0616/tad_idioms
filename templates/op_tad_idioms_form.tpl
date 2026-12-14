<h2><{$smarty.const._MA_TADIDIOMS_FORM}></h2>

<form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
    <div class="row mb-3">
        <label for="title" class="col-sm-2 col-form-label text-sm-end">
            <{$smarty.const._MA_TADIDIOMS_TITLE}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="title" value="<{$title|default:''|escape}>" id="title" class="validate[required] form-control" placeholder="<{$smarty.const._MA_TADIDIOMS_TITLE}>" required aria-required="true">
        </div>
    </div>

    <div class="row mb-3">
        <label for="juin" class="col-sm-2 col-form-label text-sm-end">
            <{$smarty.const._MA_TADIDIOMS_JUIN}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="juin" class="form-control" value="<{$juin|default:''|escape}>" id="juin" placeholder="<{$smarty.const._MA_TADIDIOMS_JUIN}>">
        </div>
    </div>

    <div class="row mb-3">
        <label for="mean" class="col-sm-2 col-form-label text-sm-end">
            <{$smarty.const._MA_TADIDIOMS_MEAN}>
        </label>
        <div class="col-sm-10">
            <textarea name="mean" class="form-control" id="mean" placeholder="<{$smarty.const._MA_TADIDIOMS_MEAN}>"><{$mean|default:''|escape}></textarea>
        </div>
    </div>

    <div class="bar">
        <{$token_form|default:''}>
        <!--編號-->
        <input type="hidden" name="sn" value="<{$sn|default:''|escape}>">
        <input type="hidden" name="op" value="<{$next_op|default:''|escape}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>

</form>