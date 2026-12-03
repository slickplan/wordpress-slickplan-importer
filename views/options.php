<?php defined('ABSPATH') || exit; ?>

<div class="notice notice-success notice-alt">
    <p>
        Your file has been uploaded, <b><?php echo (int) count($slickplan_xml['pages']); ?></b> pages detected.
        Please review the import options below and click <strong>Import Pages</strong> button.
    </p>
</div>

<form action="" method="post" id="slickplan-importer">
    <?php wp_nonce_field('slickplan-options'); ?>
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row">
                    Options:
                </th>
                <td>
                    <div class="is-flex">
                        <?php $this->displayPageTypesDropdown('page_type', true, 'Import as', false, $slickplan_xml['import_form']['page_type'] ?? null); ?>
                    </div>
                    <br><hr><br>
                    <?php
                    $slickplan_title = (isset($slickplan_xml['settings']['title']) and $slickplan_xml['settings']['title'])
                        ? $slickplan_xml['settings']['title']
                        : $slickplan_xml['title'];
                    $slickplan_checkboxes = [];
                    if ($slickplan_title) {
                        $slickplan_checkboxes[] = $this->displayCheckbox(
                            'settings_title',
                            'Update site title to: <cite>' . esc_html($slickplan_title) . '</cite>',
                            (bool) ($slickplan_xml['import_form']['settings_title'] ?? false),
                            'General Settings &rarr; Site Title'
                        );
                    }
                    if (isset($slickplan_xml['settings']['tagline']) and $slickplan_xml['settings']['tagline']) {
                        $slickplan_checkboxes[] = $this->displayCheckbox(
                            'settings_tagline',
                            'Update tagline to: <cite>' . esc_html($slickplan_xml['settings']['tagline']) . '</cite>',
                            (bool) ($slickplan_xml['import_form']['settings_tagline'] ?? false),
                            'General Settings &rarr; Tagline'
                        );
                    }
                    if (isset($slickplan_xml['settings']['language']) and $slickplan_xml['settings']['language']) {
                        $slickplan_languages = wp_get_available_translations();
                        if (is_array($slickplan_languages) and isset($slickplan_languages[$slickplan_xml['settings']['language']])) {
                            $slickplan_checkboxes[] = $this->displayCheckbox(
                                'settings_language',
                                'Update site language to <cite>' . esc_html($slickplan_languages[$slickplan_xml['settings']['language']]['native_name']) . '</cite>',
                                (bool) ($slickplan_xml['import_form']['settings_language'] ?? false),
                                'General Settings &rarr; Site Language'
                            );
                        }
                    }
                    $slickplan_checkboxes[] = $this->displayCheckbox(
                        'create_menu',
                        'Create menu from imported pages, menu name: ',
                        (bool) ($slickplan_xml['import_form']['create_menu'] ?? false),
                        'Appearance &rarr; Menus',
                        '1',
                        'checkbox',
                        '',
                        '<input type="text" name="slickplan_importer[menu_name]" value="' . esc_attr($slickplan_xml['import_form']['menu_name'] ?? 'Slickplan') . '">'
                    );
                    // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with escaped values
                    echo '<div>' . implode('</div><div style="margin-top: 15px;">', $slickplan_checkboxes) . '</div>';
                    ?>
                </td>
            </tr>
            <tr><td colspan="2"><hr></td></tr>
            <tr>
                <th scope="row">
                    Format page titles:
                </th>
                <td id="slickplan-page-titles-radios">
                    <?php
                    $slickplan_radios = [];
                    $slickplan_radios[] = $this->displayRadio(
                        'titles_change',
                        'No change',
                        '',
                        '',
                        !($slickplan_xml['import_form']['titles_change'] ?? false)
                    );
                    $slickplan_radios[] = $this->displayRadio(
                        'titles_change',
                        'Capitalize first character of the first word',
                        'ucfirst',
                        'This is an example page title',
                        ($slickplan_xml['import_form']['titles_change'] ?? null) === 'ucfirst'
                    );
                    $slickplan_radios[] = $this->displayRadio(
                        'titles_change',
                        'Capitalize the first character of each word',
                        'ucwords',
                        'This Is An Example Page Title',
                        ($slickplan_xml['import_form']['titles_change'] ?? null) === 'ucwords'
                    );
                    echo implode('<br><br>', $slickplan_radios); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>
                </td>
            </tr>
            <tr><td colspan="2"><hr></td></tr>
            <tr>
                <th scope="row">
                    Content settings:
                </th>
                <td id="slickplan-page-content-radios">
                    <?php
                    $slickplan_radio = $this->displayRadio(
                        'content',
                        'Import page contents from Content Planner',
                        'contents',
                        '',
                        ($slickplan_xml['import_form']['content'] ?? null) === 'contents'
                    );
                    if (isset($slickplan_content_languages) and count($slickplan_content_languages) > 1) {
                        $slickplan_radio .= '<br class="content-suboption-br">'
                            . '<span class="content-suboption" style="display: inline-block; padding: 5px 0 0 20px;">'
                            . $this->displayDropdown(
                                'content_lang',
                                'Language',
                                $slickplan_content_languages,
                                $slickplan_xml['import_form']['content_lang'] ?? null,
                            )
                            . '</span>';
                    }
                    if (isset($slickplan_no_of_files) and $slickplan_no_of_files) {
                        $slickplan_radio .= '<br class="content-suboption-br">'
                            . '<span class="content-suboption" style="display: inline-block; padding: 5px 0 0 20px;">'
                            . $this->displayCheckbox(
                                'content_files',
                                'Import files to Media Library',
                                (bool) ($slickplan_xml['import_form']['content_files'] ?? true),
                                'Downloading files may take a while'
                                    . ((isset($slickplan_filesize_total) and $slickplan_filesize_total)
                                        ? ', approx. total size: ' . size_format($slickplan_filesize_total)
                                        : ''
                                    )
                            )
                            . '</span>';
                    }
                    $slickplan_radios = [$slickplan_radio];
                    $slickplan_radios[] = $this->displayRadio(
                        'content',
                        'Import page notes as content',
                        'desc',
                        '',
                        ($slickplan_xml['import_form']['content'] ?? null) === 'desc'
                    );
                    $slickplan_radios[] = $this->displayRadio(
                        'content',
                        'Do not import any content',
                        '',
                        '',
                        !($slickplan_xml['import_form']['content'] ?? null)
                    );
                    echo implode('<br><br>', $slickplan_radios); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    ?>
                </td>
            </tr>
            <?php if (isset($slickplan_xml['users']) and is_array($slickplan_xml['users']) and count($slickplan_xml['users'])) { ?>
                <tr><td colspan="2"><hr></td></tr>
                <tr>
                    <th scope="row">
                        Users mapping:
                    </th>
                    <td style="margin-trim: block-end;">
                        <?php
                        $slickplan_margin = '0';
                        foreach ($slickplan_xml['users'] as $slickplan_user_id => $slickplan_data) {
                            $slickplan_name = [];
                            if (isset($slickplan_data['firstName']) and $slickplan_data['firstName']) {
                                $slickplan_name[] = $slickplan_data['firstName'];
                            }
                            if (isset($slickplan_data['lastName']) and $slickplan_data['lastName']) {
                                $slickplan_name[] = $slickplan_data['lastName'];
                            }
                            if (isset($slickplan_data['email']) and $slickplan_data['email']) {
                                if (count($slickplan_name)) {
                                    $slickplan_data['email'] = '(' . $slickplan_data['email'] . ')';
                                }
                                $slickplan_name[] = $slickplan_data['email'];
                            }
                            if (!count($slickplan_name)) {
                                $slickplan_name[] = $slickplan_user_id;
                            }
                            ?>
                            <div class="is-flex" style="margin-top: <?php echo esc_attr($slickplan_margin); ?>">
                                <p><?php echo esc_html(implode(' ', $slickplan_name)); ?>:</p>
                                <?php $this->displayUsersDropdown('users_map][' . $slickplan_user_id, $slickplan_xml['import_form']['users_map'][$slickplan_user_id] ?? ''); ?>
                            </div>
                            <?php $slickplan_margin = '5px'; ?>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <br>
    <?php if (isset($slickplan_xml['sitemap']) and is_array($slickplan_xml['sitemap']) and count($slickplan_xml['sitemap'])) { ?>
        <input class="button button-primary" type="submit" value="Import Pages">
        <a href="<?php echo esc_url($this->_getAdminUrl()); ?>" class="button button-secondary">Cancel</a>
    <?php } else { ?>
        <a href="<?php echo esc_url($this->_getAdminUrl()); ?>" class="button button-secondary">Back</a>
    <?php } ?>
</form>
