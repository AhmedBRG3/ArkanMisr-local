<?php if ( ! defined( 'UB' ) ) die( 'Forbidden' );

class UB_Ext_Backups_Task_Type_Download_Type_Register extends UB_Type_Register {
	protected function validate_type(UB_Type $type) {
		return $type instanceof UB_Ext_Backups_Task_Type_Download_Type;
	}
}
