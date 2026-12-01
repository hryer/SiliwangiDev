<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Send CodeIgniter log messages to the PHP error log (stderr in the
 * container) instead of files, so the app works on a read-only filesystem.
 */
class MY_Log extends CI_Log {

	public function write_log($level, $msg)
	{
		$level = strtoupper($level);
		if ( ! isset($this->_levels[$level]) OR ($this->_levels[$level] > $this->_threshold))
		{
			return FALSE;
		}

		error_log('CI '.$level.': '.$msg);
		return TRUE;
	}
}
