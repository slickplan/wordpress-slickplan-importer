<?php defined('ABSPATH') || exit; ?>

<div class="notice notice-info notice-alt">
    <p>You can import your content as new pages, posts, or custom posts. It is also possible to exclude some pages or overwrite existing posts/pages.</p>
</div>

<div id="slickplan-floating" class="hidden">
    <div><a href="#" class="select-all">Select All</a></div>
    <div><a href="#" class="deselect-all">Deselect All</a></div>
    <div>|</div>
    <div>Selected (<span class="counter"></span>):</div>
    <select name="custom_action">
        <option value="new">New&hellip;</option>
        <option value="overwrite">Overwrite&hellip;</option>
        <option value="exclude">Exclude</option>
    </select>
    <?php
    $this->displayPageTypesDropdown('custom_type', false, '', true);
    $slickplan_hierarchicalPostTypes = get_post_types(['hierarchical' => true]);
    $slickplan_statuses = ['publish', 'pending', 'draft', 'future', 'private'];
    foreach ($this->getAvailablePageTypes() as $slickplan_pageType) {
        $slickplan_name = 'custom_list_' . $slickplan_pageType['key'];
        if (in_array($slickplan_pageType['key'], $slickplan_hierarchicalPostTypes, true)) {
            // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- query arguments, wp_dropdown_pages() escapes its own output
            wp_dropdown_pages([
                'name' => $slickplan_name,
                'post_type' => $slickplan_pageType['key'],
                'post_status' => $slickplan_statuses,
            ]);
            // phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
        } else {
            $slickplan_posts = get_posts([
                'numberposts' => 999999,
                'posts_per_page' => -1,
                'post_type' => $slickplan_pageType['key'],
                'post_status' => $slickplan_statuses,
            ]);
            ?>
            <select name="<?php echo esc_attr($slickplan_name); ?>">
                <?php foreach ($slickplan_posts as $slickplan_single) { ?>
                    <option value="<?php echo esc_attr($slickplan_single->ID); ?>"><?php echo esc_html($slickplan_single->post_title); ?></option>
                <?php } ?>
            </select>
            <?php
        }
    }
    ?>
    <button class="button button-secondary" type="button">Apply</button>
</div>

<form action="" method="post" id="slickplan-importer">
    <?php wp_nonce_field('slickplan-mapping'); ?>
    <table class="wp-list-table widefat fixed striped table-view-list pages">
        <thead>
            <tr>
                <td class="check-column"></td>
                <th scope="col" class="column-primary">
                    Page title
                    <a href="#" class="collapse-all" title="Collapse All"><span class="dashicons dashicons-arrow-up"></span></a>
                    <a href="#" class="expand-all" title="Expand All"><span class="dashicons dashicons-arrow-down"></span></a>
                </th>
                <th scope="col">Import as&hellip;</th>
            </tr>
        </thead>
        <tbody id="slickplan-mapping-list">
            <?php
            foreach (['home', 'main', 'util', 'foot'] as $slickplan_type) {
                if (isset($slickplan_xml['sitemap'][$slickplan_type]) and is_array($slickplan_xml['sitemap'][$slickplan_type])) {
                    $this->renderPagesTable($slickplan_xml['sitemap'][$slickplan_type]);
                }
            }
            ?>
        </tbody>
    </table>
    <br>
    <?php if (isset($slickplan_xml['sitemap']) and is_array($slickplan_xml['sitemap']) and count($slickplan_xml['sitemap'])) { ?>
        <input class="button button-primary" type="submit" value="Import Pages">
    <?php } ?>
    <a href="<?php echo esc_url($this->_getAdminUrl('options')); ?>" class="button button-secondary">Back</a>
    <script>
        window.SLICKPLAN_JSON = <?php echo !empty($slickplan_mappingJson) ? wp_json_encode($slickplan_mappingJson, JSON_HEX_TAG) : 'null'; ?>
    </script>
    <input type="hidden" name="slickplan_importer[json]" value="" id="slickplan-map-json">
</form>

<script type="text/html" id="slickplan-pages"></script>
<script type="text/html" id="slickplan-types"></script>
