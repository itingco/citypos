<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

//include_once APPPATH.'../vendor/mpdf/mpdf/mpdf.php';
include_once APPPATH . '../vendor/autoload.php';

class M_pdf
{

    public $param;
    public $pdf;

    public function __construct($param = '"en-GB-x","F4","","",10,10,10,10,6,3')
    {
        if (is_array($param)) {
            $param = $param[0];
        }

        $this->param = $param;
        $this->pdf = new mPDF($this->param);
    }
}
