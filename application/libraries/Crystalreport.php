<?php

class Crystalreport
{
    var $_Pdf;
    var $_Report;
    var $_Object;
    var $_path = '';
    var $_file;
    var $_config;
    var $_i = 3;
    var $_collect;
    var $_orientation;
    var $_uid;
    var $pagesize = array(
        'D' => array(210, 330),
        'L' => array(330, 210),
        'C' => array(590, 360)
    );
	var $_ext = [
    	'29' => '.xls',
		'31' => '.pdf',
		'14' => '.doc'
	]; // Type Format Report
	var $_content = [
    	'29' => 'application/vnd.ms-excel',
		'31' => 'application/pdf',
		'14' => 'application/msword'
	];
    public function __construct($params)
    {
        $CI = &get_instance();
        $this->_path = dirname(APPPATH) . '/file/reports/';
        $this->_file = $params['file'];
        $this->_orientation = isset($params['orientation']) ? $params['orientation'] : "C";
        //echo $this->_path.$params['modul'].'/'.$this->_file.".rpt";exit;
        $this->_Object = new COM('CrystalReports115.ObjectFactory.1')or die("Unable to instantiate Crystall Report");
        $this->_Report = $this->_Object->CreateObject('CrystalDesignRunTime.Application.11')->OpenReport($this->_path . '/' . $this->_file . ".rpt", 1);
        $this->_Report->EnableParameterPrompting = 0;
        $this->_config['server'] = $CI->db->hostname;
        $this->_config['database'] = $CI->db->database;
        $this->_config['uid'] = $CI->db->username;
        $this->_config['pass'] = $CI->db->password;
    }

    public function ClearData()
    {
        $this->_Report->DiscardSavedData();
    }

    public function SetConnectionTable($idk)
    {
        $Ci = $this->_Object->CreateObject('CrystalReports.ConnectionInfo');
        $this->_Report->Database->Tables($idk)->SetLogOnInfo(
            $this->_config['server'],
            $this->_config['database'],
            $this->_config['uid'],
            $this->_config['pass']
        );
        $database = $this->_Report->Database->Tables($idk)->LogOnDatabaseName;
        $Location =  $this->_Report->Database->Tables($idk)->Location;
        $this->_Report->Database->Tables($idk)->Location = $database . '.dbo.' . $Location;
        //echo "<pre>";
        //echo FCPATH.'assets/provsu/img/logo/logologin.png';
        //echo '<img src="'.FCPATH.'\assets\provsu\img\logo\logologin.bmp'.'">';exit;
        //$this->_Report->Sections(2)->ReportObjects->Item("Logo")->SetOleLocation($filename);
        //com_print_typeinfo($this->_Report->Sections(2)->ReportObjects->Item("Logo"));exit;

    }

    public function SetParameterField($idk, $value)
    {
        $this->_Report->ParameterFields($idk)->SetCurrentValue($value);
    }

    public function SetConnectionSubReport($rptName, $idx)
    {
        $sub = $this->_Report->OpenSubReport($rptName);
        $database = $this->_Report->Database->Tables(1)->LogOnDatabaseName;
        $sub->Database->Tables($idx)->SetLogOnInfo(
            $this->_config['server'],
            $this->_config['database'],
            $this->_config['uid'],
            $this->_config['pass']
        );
        $Location = $sub->Database->Tables($idx)->Location;
        $sub->Database->Tables($idx)->Location = $database . '.dbo.' . $Location;
        //$sub->Database->Tables($idx)->SubLocation = 'apbd_medan'.'.dbo.'.$Location;
        //$sub->Database->Tables($idx)->SetTableLocation('apbd_medan'.'.dbo.'.$Location, 'apbd_medan'.'.dbo.'.$Location, '');

    }

    public function CollectReport($Id_User = null)
    {
        $CI = &get_instance();
		$this->_uid = ($Id_User) == null ? $CI->session->userdata['logged_in']['Id_User'] : $Id_User;
        $this->_Pdf = $this->_path . 'Pdf/' . $this->_file . $this->_i . '_' . $this->_uid . 'pdf';
        $this->_Report->ReadRecords();

        //export to PDF process
        $this->_Report->ExportOptions->DiskFileName = $this->_Pdf; //export to pdf
        $this->_Report->ExportOptions->PDFExportAllPages = true;
        $this->_Report->ExportOptions->DestinationType = 1; // export to file
        $this->_Report->ExportOptions->FormatType = 31;
        $this->_Report->Export(false);
        $this->_i++;
        $this->_collect[] = $this->_Pdf;
    }

    public function generateReport($filename, $type, $Id_User = null)
    {
        $CI = &get_instance();
		$this->_uid = ($Id_User) == null ? $CI->session->userdata['logged_in']['Id_User'] : $Id_User;
        $this->_Pdf = $this->_path . 'Pdf/' . $this->_file . $this->_i . '_' . $this->_uid . $this->_ext[(string) $type];
        $this->_Report->ReadRecords();

        //export to PDF process
        $this->_Report->ExportOptions->DiskFileName = $this->_Pdf; //export to pdf
        $this->_Report->ExportOptions->PDFExportAllPages = true;
        $this->_Report->ExportOptions->DestinationType = 1; // export to file
        $this->_Report->ExportOptions->FormatType = (int) $type;
        $this->_Report->Export(false);
        $this->_Report = null;
        $this->_Object = null;
        header('Content-type: ' . $this->_content[(string) $type]);
        header('Content-Disposition: inline; filename="' . $filename . $this->_ext[(string) $type] . '"');
        //header('Content-Transfer-Encoding: binary');
        //header('Content-Length: ' . filesize($this->_Pdf));
        //header('Accept-Ranges: bytes');
        header('Cache-Control: public, must-revalidate, max-age=0');
        header('Pragma: public');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        @readfile($this->_Pdf);
    }

    public function generateReportDownload($type, $Id_User = null)
    {

        $CI = &get_instance();
        $CI->load->helper('download');
		$this->_uid = ($Id_User) == null ? $CI->session->userdata['logged_in']['Id_User'] : $Id_User;
        $this->_Pdf = $this->_path . 'Pdf/' . $this->_file . $this->_i . '_' . $this->_uid . $this->_ext[(string) $type];
        $this->_Report->ReadRecords();

        //export to PDF process
        $this->_Report->ExportOptions->DiskFileName = $this->_Pdf; //export to pdf
        $this->_Report->ExportOptions->PDFExportAllPages = true;
        $this->_Report->ExportOptions->DestinationType = 1; // export to file
        $this->_Report->ExportOptions->FormatType = (int) $type; //29 excel, 31 pdf, 14 doc
        $this->_Report->Export(false);
        $this->_Report = null;
        $this->_Object = null;
        force_download($this->_Pdf, NULL);
    }
}
