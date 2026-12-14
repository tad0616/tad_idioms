<div class="container-fluid mod-tad-idioms-admin mb-4">
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>

<{literal}>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        if (window.bootstrap && typeof window.bootstrap.Tooltip === 'function') {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
                new window.bootstrap.Tooltip(el);
            });
        }
    });
</script>
<{/literal}>
