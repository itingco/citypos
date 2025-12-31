<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function addMenu()
{
    $_CI        = &get_instance();
    $Data       = [];
    $Id_User    = $_CI->session->logged_in['Id_User'];
    $queryMenu  = $_CI->m_menu->listMenuUser($Id_User);

    for ($i = 0; $i < count($queryMenu); $i++) {
        $query  = $_CI->m_menu->listSubMenuUser($Id_User, $queryMenu[$i]['Id_Menu']);
        $SubMenu[$i] = [];

        array_push($Data, $queryMenu[$i]);

        for ($b = 0; $b < count($query); $b++) {
            $DataSub = [
                'Nama_Menu' => $query[$b]['Nama_Menu'],
                'Link'      => $query[$b]['Link']
            ];
            array_push($SubMenu[$i], $DataSub);
        }

        array_push($Data[$i], $SubMenu[$i]);
    }
    return $Data;
}

function isAksi($Hal)
{
    $_CI        = &get_instance();
    $Id_User    = $_CI->session->logged_in['Id_User'];

    $Data       = $_CI->m_menu->getAksi($Id_User, $Hal);
    return $Data;
}
