<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

function createFrontCard($path, $no_voucher, $range_time)
{
	try {
		$image1 = imagecreatefrompng('file/images/voucher/voucher50k.png');
		$image2 = createBarcode($no_voucher);
		$textColor = imagecolorallocate($image1, 0, 0, 0);
		$fontPath = FCPATH . '/include/fonts/Roboto-Regular.ttf';
		// imagettftext($image1, 18, 0, 150, 590, $textColor, $fontPath, $range_time);
		imagecopymerge($image1, $image2, 130, 405, 0, 0, 900, 140, 100);
		imagesavealpha($image1, true);

		imagepng($image1, $path . $no_voucher . '.png');
		imagedestroy($image1);
		return true;
	} catch (\Throwable $th) {
		echo json_encode($th->getMessage());
		return false;
	}
}

function createFrontCard2($path, $no_voucher, $range_time, $nominal)
{
    try {
        $image1 = imagecreatefrompng('file/images/voucher/voucher_december.png');
        
        $textColorBlack = imagecolorallocate($image1, 0, 0, 0);
        $textColorRed = imagecolorallocate($image1, 255, 0, 0);
        
        $fontPath = FCPATH . '/include/fonts/Roboto-Regular.ttf';
        $fontBoldPath = FCPATH . '/include/fonts/Roboto-Bold.ttf';
        
        $fontSizeVoucher = 70; 
        $xVoucher = 2100; 
        $yVoucher = 1750; 
        imagettftext($image1, $fontSizeVoucher, 0, $xVoucher, $yVoucher, $textColorBlack, $fontBoldPath, $no_voucher);

        $fontSizeNominal = 60;
        $xNominal = 4300; 
        $yNominal = 200; 
        imagettftext($image1, $fontSizeNominal, 0, $xNominal, $yNominal, $textColorBlack, $fontBoldPath, 'Rp ' . number_format($nominal, 0, ',', '.'));
        imagesavealpha($image1, true);

        imagepng($image1, $path . $no_voucher . '.png');
        imagedestroy($image1);
        return true;
    } catch (\Throwable $th) {
        echo json_encode($th->getMessage());
        return false;
    }
}


function createBackCard($path, $card_number, $level)
{
	try {
		$image1 = imagecreatefrompng('file/images/memberCard/belakang/' . $level . '.png');
		$image2 = createBarcode($card_number);
		imagecopymerge($image1, $image2, 53, 528, 0, 0, 900, 140, 100);
		imagesavealpha($image1, true);
		imagepng($image1, $path . 'belakang.png');
		imagedestroy($image1);
		return true;
	} catch (\Throwable $th) {
		return false;
	}
}

function createBarcode($card_number)
{
	$color = [14, 14, 14];
	$generator = new Picqer\Barcode\BarcodeGeneratorPNG();
	$barcode = $generator->getBarcode($card_number, $generator::TYPE_CODE_128, 4, 90, $color);
	return imagecreatefromstring($barcode);
}

function cardNumberFormat($code)
{
	$arr = str_split($code);
	$result = '';
	for ($i = 0; $i < count($arr); $i++) {
		if ($i % 4 == 0) {
			$result .= ' ';
		}
		$result .= $arr[$i];
	}
	return $result;
}

function getRandomString($n)
{
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$randomString = '';

	for ($i = 0; $i < $n; $i++) {
		$index = rand(0, strlen($characters) - 1);
		$randomString .= $characters[$index];
	}

	return $randomString;
}
