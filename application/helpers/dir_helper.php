<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

function deleteDir($dirPath)
{
	if (!is_dir($dirPath)) {
		throw new InvalidArgumentException("$dirPath must be a directory");
	}
	if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
		$dirPath .= '/';
	}
	$files = glob($dirPath . '*', GLOB_MARK);
	foreach ($files as $file) {
		if (is_dir($file)) {
			deleteDir($file);
		} else {
			unlink($file);
		}
	}
	rmdir($dirPath);
}

function createZip($zip, $dir)
{
	try {
		if (is_dir($dir)) {
			$dh = opendir($dir);
			if ($dh) {
				$arr = array();
				$status = false;
				while (($status = $file = readdir($dh)) !== false) {
					// echo "filename:" . $file . "<br>";
					array_push($arr, $file);
					if (is_file($dir . $file)) {
						if ($file != '' && $file != '.' && $file != '..') {
							$zip->addFile(($dir . $file), basename($dir) . '/' . $file);
						}
					} else {
						if (is_dir($dir . $file)) {
							if ($file != '' && $file != '.' && $file != '..') {
								$zip->addEmptyDir($file);
								$folder = $dir . $file . '/';
								createZip($zip, $folder);
							}
						}
					}
				}
				closedir($dh);
			}
		}
		return $zip;
		// $zip->close();
		// // unlink($dir . '*.png');
		// $this->getZipFile();
	} catch (\Throwable $th) {
		echo json_encode($th->getMessage());
		$result['Msg'] = $th->getMessage();
		$result['Status'] = false;
	}
}
