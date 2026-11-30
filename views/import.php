<?php defined('SLICKPLAN_PLUGIN_PATH') or exit('No direct access allowed'); ?>

<?php if (!empty($this->pages)) { ?>
    <script type="text/javascript">
        window.SLICKPLAN_JSON = <?php echo wp_json_encode(['pages' => $this->pages, 'types' => $this->getPostTypes(true)], JSON_HEX_TAG); ?>;
    </script>
<?php } ?>

<div class="notice notice-error notice-alt slickplan-show-error" style="display: none"></div>

<form action="#" method="post" id="slickplan-importer">
    <?php wp_nonce_field(); ?>
    <h3>Importing Pages&hellip;</h3>
    <div class="notice notice-success notice-alt slickplan-show-summary" style="display: none">
        <p>Pages have been imported. Thank you for using <a href="https://slickplan.com/" target="_blank">Slickplan</a> Importer.</p>
    </div>
    <div id="slickplan-progressbar" class="progressbar"><div class="progress-label">0%</div></div>
    <hr>
    <div class="slickplan-summary"></div>
</form>
