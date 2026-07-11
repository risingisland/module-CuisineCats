<?php
/**
 * Module Name: Cuisine Categories
 * Module ID: cuisinecats
 * Description: Lists gs_Cuisine categories with item count and a quick edit link.
 * Version: 1.0
 * Default W: 6
 * Default H: 4
 */

if (!defined('IN_GS')) { die('You cannot load this page directly.'); }

$i18n_m = dash_module_i18n('cuisinecats');

// Unique scoped ID so styles don't bleed into other modules
$uid = 'ccat_' . substr(md5(__FILE__), 0, 6);

// Check gs_Cuisine is active
$plugin_ok = function_exists('cuisine_db') && function_exists('cuisine_get_settings');

$categories = [];
$counts     = [];

if ($plugin_ok) {
    try {
        $db  = cuisine_db();
        $res = $db->query('SELECT * FROM cuisine_categories ORDER BY sort_order ASC, id ASC');
        while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
            $categories[] = $row;
        }
        $res2 = $db->query('SELECT category_id, COUNT(*) as cnt FROM cuisine_items GROUP BY category_id');
        while ($row = $res2->fetchArray(SQLITE3_ASSOC)) {
            $counts[$row['category_id']] = (int)$row['cnt'];
        }
    } catch (\Throwable $e) {
        $categories = [];
        $counts     = [];
    }
}

$edit_base   = 'load.php?id=gs_Cuisine';
$new_cat_url = $edit_base . '&cq_new_cat=1';
?>

<style>
#<?php echo $uid ?> .ccat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}
#<?php echo $uid ?> .ccat-header h3 {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
#<?php echo $uid ?> .ccat-btn-new {
    display: inline-block;
    background: #0094f0;
    color: #fff;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 4px;
    text-decoration: none;
    white-space: nowrap;
}
#<?php echo $uid ?> .ccat-btn-new:hover { background: #007acc; }
#<?php echo $uid ?> .ccat-table-wrap { max-height: 260px; overflow-y: auto; }
#<?php echo $uid ?> .ccat-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}
#<?php echo $uid ?> .ccat-table th {
    text-align: left;
    padding: 5px 8px;
    border-bottom: 2px solid #eee;
    color: #888;
    font-weight: 600;
    white-space: nowrap;
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 1;
}
#<?php echo $uid ?> .ccat-table td {
    padding: 5px 8px;
    border-bottom: 1px solid #f3f3f3;
    vertical-align: middle;
}
#<?php echo $uid ?> .ccat-table tr:last-child td { border-bottom: none; }
#<?php echo $uid ?> .ccat-table tr:hover td { background: #fafafa; }
#<?php echo $uid ?> .ccat-name {
    font-weight: 500;
    color: #333;
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
#<?php echo $uid ?> .ccat-slug {
    color: #aaa;
    font-family: monospace;
    font-size: 11px;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
#<?php echo $uid ?> .ccat-count { color: #666; white-space: nowrap; }
#<?php echo $uid ?> .ccat-status {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
#<?php echo $uid ?> .ccat-status--on  { background: #4caf50; }
#<?php echo $uid ?> .ccat-status--off { background: #ccc; }
#<?php echo $uid ?> .ccat-actions { white-space: nowrap; text-align: center; }
#<?php echo $uid ?> .ccat-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
}
#<?php echo $uid ?> .ccat-btn-edit {
    background: #e8702a;
    color: #fff;
}
#<?php echo $uid ?> .ccat-btn-edit:hover { background: #cf5f20; }
#<?php echo $uid ?> .ccat-empty {
    color: #bbb;
    font-style: italic;
    text-align: center;
    padding: 16px;
}
#<?php echo $uid ?> .ccat-missing {
    color: #856404;
    background: #fff3cd;
    border: 1px solid #ffeeba;
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 13px;
}
</style>

<div id="<?php echo $uid ?>">
    <div class="ccat-header">
        <h3>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" style="flex-shrink:0">
                <path d="M0 0h24v24H0z" fill="none"/>
                <path fill="currentColor" d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z"/>
            </svg>
            <?php echo $i18n_m('ccat_lang_Title'); ?>
        </h3>
        <?php if ($plugin_ok): ?>
        <a class="ccat-btn-new" href="<?php echo $new_cat_url; ?>">+ <?php echo $i18n_m('ccat_lang_New_Cat'); ?></a>
        <?php endif; ?>
    </div>

    <?php if (!$plugin_ok): ?>
        <p class="ccat-missing">&#9888; <?php echo $i18n_m('ccat_lang_Plugin_Not_Active'); ?></p>
    <?php elseif (empty($categories)): ?>
        <p class="ccat-empty"><?php echo $i18n_m('ccat_lang_No_Cats'); ?></p>
    <?php else: ?>
    <div class="ccat-table-wrap">
        <table class="ccat-table">
            <tr>
                <th><?php echo $i18n_m('ccat_lang_Name'); ?></th>
                <th><?php echo $i18n_m('ccat_lang_Slug'); ?></th>
                <th><?php echo $i18n_m('ccat_lang_Items'); ?></th>
                <th><?php echo $i18n_m('ccat_lang_Status'); ?></th>
                <th style="text-align:center"><?php echo $i18n_m('ccat_lang_Action'); ?></th>
            </tr>
            <?php foreach ($categories as $cat):
                $name      = htmlspecialchars($cat['name'], ENT_QUOTES);
                $slug      = htmlspecialchars($cat['slug'], ENT_QUOTES);
                $count     = $counts[$cat['id']] ?? 0;
                $active    = (int)$cat['active'];
                $edit_url  = $edit_base . '&cq_open_cat=' . (int)$cat['id'];
            ?>
            <tr>
                <td class="ccat-name" title="<?php echo $name; ?>"><?php echo $name; ?></td>
                <td class="ccat-slug" title="<?php echo $slug; ?>"><?php echo $slug; ?></td>
                <td class="ccat-count">
                    <?php echo $count; ?> <?php echo $count !== 1 ? $i18n_m('ccat_lang_Items_Short') : $i18n_m('ccat_lang_Item_Short'); ?>
                </td>
                <td>
                    <span class="ccat-status ccat-status--<?php echo $active ? 'on' : 'off'; ?>"
                          title="<?php echo $active ? $i18n_m('ccat_lang_Active') : $i18n_m('ccat_lang_Inactive'); ?>">
                    </span>
                </td>
                <td class="ccat-actions">
                    <a class="ccat-btn ccat-btn-edit" href="<?php echo $edit_url; ?>"
                       title="<?php echo $i18n_m('ccat_lang_Edit'); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 16 16">
                            <path fill="#fff" d="M10.529 1.764a2.621 2.621 0 1 1 3.707 3.707l-.779.779L9.75 2.543zM9.043 3.25L2.657 9.636a2.96 2.96 0 0 0-.772 1.354l-.87 3.386a.5.5 0 0 0 .61.608l3.385-.869a2.95 2.95 0 0 0 1.354-.772l6.386-6.386z"/>
                        </svg>
                        <?php echo $i18n_m('ccat_lang_Edit'); ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>
</div>
