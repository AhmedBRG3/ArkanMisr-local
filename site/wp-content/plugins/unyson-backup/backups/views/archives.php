<?php if ( ! defined( 'UB' ) ) die( 'Forbidden' );
/**
 * @var array $archives
 * @var bool $is_busy
 */

if (!class_exists('_UB_Ext_Backups_List_Table')) {
	ub_include_file_isolated(
		UNYSON_BACKUP_PLUGIN_PATH . '/backups/includes/list-table/class--ub-ext-backups-list-table.php'
	);
}

$list_table = new _UB_Ext_Backups_List_Table(array(
	'archives' => $archives
));

$list_table->display();
