<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Masters;

class APIController extends BaseController
{
    public function index()
    {
        //
    }
    public function createdata(){
        $update_data = [
            'contact' => $this->request->getVar('contact'),
            'address' => $this->request->getVar('address'),
            'email'  => $this->request->getVar('email'),
            'facebook'  => $this->request->getVar('facebook'),
            'twitter'  => $this->request->getVar('twitter'),
            'instegram'  => $this->request->getVar('instegram'),
            'linkin'  => $this->request->getVar('linkin'),
            'youtube'  => $this->request->getVar('youtube'),
        ];
        var_dump($update_data);
        die($update_data);
    }

    public function getmaster($type){
        $dataModel = new Masters();
        $response_data=$dataModel->where('master_type',$type)->findAll();
        $json=json_encode($response_data);
        echo $json;
        //echo str_replace("]","",str_replace("[","",$json));
    }
}
