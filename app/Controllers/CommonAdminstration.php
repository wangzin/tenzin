<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AboutModel;
use App\Models\Contact;
use App\Models\FileModel;
use App\Models\MailTemplate;
use App\Models\Menu;
use App\Models\Sliders;
use App\Models\SubMenu;
use App\Models\Pages;
use App\Models\Songs;
use App\Models\Comment;
use App\Models\Registration;

use Exception;

class CommonAdminstration extends BaseController
{
    private function getgeneraldata(){
        $data=null;
        $dataModel = new AboutModel();
        $data['abouts'] = $dataModel->first();
        return $data;
    }
    public function abouts(){
        $session = session();
        $dataModel = new AboutModel();
        $data=$this->getgeneraldata();
        $data['data'] = $dataModel->first();
        $session->setFlashdata('page', 'admin/pages/administration/abouts');
        return view('admin/dashboard',$data);
    }
    
    public function update_abouts(){
        $dataModel = new AboutModel();
        $logo_path=$this->request->getVar('imageid');
        if(!empty($_FILES["logo"]["name"])){
            $fle='images/'.$this->request->getVar('imageid');
            if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                unlink($fle);
            }
            move_uploaded_file($_FILES['logo']['tmp_name'],'images/'.$_FILES["logo"]["name"]);
            $logo_path=$_FILES["logo"]["name"];
        }
        $update_data = [
            'contact' => $this->request->getVar('contact'),
            'address' => $this->request->getVar('address'),
            'email'  => $this->request->getVar('email'),
            'facebook'  => $this->request->getVar('facebook'),
            'twitter'  => $this->request->getVar('twitter'),
            'instegram'  => $this->request->getVar('instegram'),
            'linkin'  => $this->request->getVar('linkin'),
            'youtube'  => $this->request->getVar('youtube'),
            'logo'  =>$logo_path,
        ];
        $dataModel->update(1,$update_data);
        return redirect()->to('/admininistration/abouts');
    }
    
    public function organization(){
        $session = session();
        $dataModel = new AboutModel();
        $data=$this->getgeneraldata();
        $data['data'] = $dataModel->first();
        $session->setFlashdata('page', 'admin/pages/administration/organization');
        return view('admin/dashboard',$data);
    }

    function delete_message(){
        $dataModel = new Contact();
        $dataModel->where('id',$this->request->getVar('record_id'))->delete();
        return redirect()->to('/dashboard');
    }

    public function update_organization(){
        $dataModel = new AboutModel();
        $image_path=$this->request->getVar('imageid');
        if($_FILES["image"]["name"]!="" && !empty($_FILES["image"]["name"])){
            $fle='images/'.$this->request->getVar('imageid');
            if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                unlink($fle);
            }
            move_uploaded_file($_FILES['image']['tmp_name'],'images/'.$_FILES["image"]["name"]);
            $image_path=$_FILES["image"]["name"];
        }
        $update_data = [
            'mission'  => $this->request->getVar('mission'),
            'vission'  => $this->request->getVar('vission'),
            'org_name'  => $this->request->getVar('org_name'),
            'location_map'  => $this->request->getVar('location_map'),
            'description'  => $this->request->getVar('description'),
            'image'  =>$image_path,
        ];
        $dataModel->update(1,$update_data);
        return redirect()->to('admininistration/organization');
    }


    public function manage_menu(){
        $session = session();
        $data=$this->getgeneraldata();
        $dataModel = new Menu();
        $response_data=$dataModel->findAll();
        $data['data'] = $response_data;
        $session->setFlashdata('page', 'admin/pages/administration/manage_menu');
        return view('admin/dashboard',$data);
    }
    
    public function update_menu(){
        $dataModel = new Menu();
        if($this->request->getVar('name')!=null){
            $image_path=$this->request->getVar('imageid');
            if($this->request->getVar('delete_image')!=null && $this->request->getVar('delete_image')!="null"){
                $fle='images/menu/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
            }
            if($_FILES["image"]["name"]!="" && !empty($_FILES["image"]["name"])){
                $fle='images/menu/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
                move_uploaded_file($_FILES['image']['tmp_name'],'images/menu/'.$_FILES["image"]["name"]);
                $image_path=$_FILES["image"]["name"];
            }
            $update_data = [
                'name'  => $this->request->getVar('name'),
                'has_submenu'  => $this->request->getVar('has_submenu'),
                'description'  => $this->request->getVar('description'),
                'image'  =>$image_path,
            ];
            if($this->request->getVar('has_submenu')=="Yes"){
                $update_data = [
                    'name'  => $this->request->getVar('name'),
                    'has_submenu'  => $this->request->getVar('has_submenu'),
                    'description'  => null,
                    'image'  =>null,
                ];
                $fle='images/menu/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
            }
            if($this->request->getVar('action_type')=="add"){
                $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
                $dataModel->insert($update_data);
            }
            if($this->request->getVar('action_type')=="edit"){
                $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
                $dataModel->update($this->request->getVar('record_id'),$update_data);
            }
        }
        return redirect()->to('admininistration/manage_menu');
    }
    
    public function update_menu_page($id=null){
        $session = session();
        try{
            $data=$this->getgeneraldata();
            $dataModel = new Menu();
            $data['data'] = $dataModel->where('id', $id)->first();
            $session->setFlashdata('page', 'admin/pages/administration/manage_menu_edit');
            return view('admin/dashboard',$data);
        }catch(Exception $e){
            die($e);
        }
        
    }

    public function delete_menu(){
        $dataModel = new Menu();
        $subModel = new SubMenu();
        $submenus=$subModel->where('menu_id',$this->request->getVar('record_id'))->findAll();
        foreach($submenus as $menu){
            $fle='images/submenu/'.$menu['image'];
            if (file_exists($fle)){
                unlink($fle);
            }
            $subModel->where('id',$menu['id'])->delete();
        }
        $fle='images/menu/'.$this->request->getVar('imageid');
        if ($this->request->getVar('imageid')!="" && file_exists($fle)){
            unlink($fle);
        }
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_menu');
    }

    public function manage_submenu(){
        $session = session();
        $data=$this->getgeneraldata();
        $menuModel = new Menu();
        $dataModel = new SubMenu();
        // $response_data=$dataModel->findAll();
        $query = $dataModel
        ->join('menus', 'menus.id = submenus.menu_id')
        ->select('submenus.*,menus.name AS menu_name');
        $data['data'] = $query->findAll();
        $data['menus'] = $menuModel->where('has_submenu', 'yes')->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/manage_submenu');
        return view('admin/dashboard',$data);
    }
    
    public function update_submenu(){
        $dataModel = new SubMenu();
        if($this->request->getVar('name')!=null){
            $image_path=$this->request->getVar('imageid');
            if($this->request->getVar('delete_image')!=null && $this->request->getVar('delete_image')!="null"){
                $fle='images/submenu/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
            }
            if($_FILES["image"]["name"]!="" && !empty($_FILES["image"]["name"])){
                $fle='images/submenu/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
                move_uploaded_file($_FILES['image']['tmp_name'],'images/submenu/'.$_FILES["image"]["name"]);
                $image_path=$_FILES["image"]["name"];
            }
            $update_data = [
                'name'  => $this->request->getVar('name'),
                'menu_id'  => $this->request->getVar('menu_id'),
                'description'  => $this->request->getVar('description'),
                'image'  =>$image_path,
            ];
            
            if($this->request->getVar('action_type')=="add"){
                $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
                $dataModel->insert($update_data);
            }
            if($this->request->getVar('action_type')=="edit"){
                $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
                $dataModel->update($this->request->getVar('record_id'),$update_data);
            }
        }
        return redirect()->to('admininistration/manage_submenu');
    }
    
    public function update_submenu_page($id=null){
        $session = session();
        $data=$this->getgeneraldata();
        $menuModel = new Menu();
        $dataModel = new SubMenu();
        $data['data'] = $dataModel->where('id', $id)->first();
        $data['menus'] = $menuModel->where('has_submenu', 'yes')->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/manage_submenu_edit');
        return view('admin/dashboard',$data);
    }

    public function delete_submenu(){
        $dataModel = new SubMenu(); 
        $fle='images/submenu/'.$this->request->getVar('imageid');
        if ($this->request->getVar('imageid')!="" && file_exists($fle)){
            unlink($fle);
        }
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_submenu');
    }

    public function manage_sliders(){
        $session = session();
        $abt = new AboutModel();
        $data=$this->getgeneraldata();
        $data['abt_data'] = $abt->first();
        $dataModel = new Sliders();
        $response_data=$dataModel->findAll();
        $data['data'] = $response_data;
        $session->setFlashdata('page', 'admin/pages/administration/manage_sliders');
        return view('admin/dashboard',$data);
    }
    
    public function update_slider_type($id){
        $dataModel = new AboutModel();
        $update_data = [
            'slider_type'  => $id,
        ];
        $dataModel->update(1,$update_data);
        return redirect()->to('admininistration/manage_sliders');
    }
    
    public function update_sliders(){
        $dataModel = new Sliders();
        if($this->request->getVar('name')!=null){
            $image_path=$this->request->getVar('imageid');
            if($_FILES["image"]["name"]!="" && !empty($_FILES["image"]["name"])){
                $fle='images/sliders/'.$this->request->getVar('imageid');
                if ($this->request->getVar('imageid')!="" && file_exists($fle)){
                    unlink($fle);
                }
                move_uploaded_file($_FILES['image']['tmp_name'],'images/sliders/'.$_FILES["image"]["name"]);
                $image_path=$_FILES["image"]["name"];
            }
            $update_data = [
                'name'  => $this->request->getVar('name'),
                'description'  => $this->request->getVar('description'),
                'image'  =>$image_path,
            ];
            if($this->request->getVar('action_type')=="add"){
                $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
                $dataModel->insert($update_data);
            }
            if($this->request->getVar('action_type')=="edit"){
                $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
                $dataModel->update($this->request->getVar('record_id'),$update_data);
            }
        }
        return redirect()->to('admininistration/manage_sliders');
    }

    public function delete_sliders(){
        $dataModel = new Sliders();
        $fle='images/sliders/'.$this->request->getVar('imageid');
        if ($this->request->getVar('imageid')!="" && file_exists($fle)){
            unlink($fle);
        }
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_sliders');
    }

    public function loadcontact(){
        $session = session();
        $data=$this->getgeneraldata();
        $dataModel = new Contact();
        $response_data=$dataModel->findAll();
        $data['data'] = $response_data;
        $session->setFlashdata('page', 'admin/pages/administration/list_contact');
        return view('admin/dashboard',$data);
    }

    public function manage_files(){
        $session = session();
        $data=$this->getgeneraldata();
        $filedata = new FileModel();
        $data['page_data']=$filedata->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/manage_files');
        return view('admin/dashboard',$data);
    }
    
    public function update_files(){
        $dataModel = new FileModel();
        $image_path='';
        if($_FILES["path"]["name"]!="" && !empty($_FILES["path"]["name"])){
            move_uploaded_file($_FILES['path']['tmp_name'],'images/files/'.time().$_FILES["path"]["name"]);
            $image_path=time().$_FILES["path"]["name"];
        }
        $update_data = [
            'description'   => $this->request->getVar('description'),
            'name'         => $this->request->getVar('name'),
            'path'         =>$image_path,
        ];
        if($this->request->getVar('action_type')=="add"){
            $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
            $dataModel->insert($update_data);
        }
        return redirect()->to('admininistration/manage_files');
    }
    
    public function delete_files(){
        $dataModel = new FileModel();
        $fle='images/files/'.$this->request->getVar('imageid');
        if ($this->request->getVar('imageid')!="" && file_exists($fle)){
            unlink($fle);
        }
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_files');
    }
    
    public function manage_pages(){
        $session = session();
        $filedata = new Pages();
        $data=$this->getgeneraldata();
        $data['page_data']=$filedata->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/manage_pages');
        return view('admin/dashboard',$data);
    }
    
    public function update_pages(){
        $dataModel = new Pages();
        $update_data = [
            'details'   => $this->request->getVar('details'),
            'name'         => $this->request->getVar('name'),
        ];
        if($this->request->getVar('action_type')=="add"){
            $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
            $dataModel->insert($update_data);
        }
        if($this->request->getVar('action_type')=="edit"){
            $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
            $dataModel->update($this->request->getVar('record_id'),$update_data);
        }
        return redirect()->to('admininistration/manage_pages');
    }
    public function delete_pages(){
        $dataModel = new Pages();
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_pages');
    }
    
    public function edit_pages($id){
        $session = session();
        $filedata = new Pages();
        $data=$this->getgeneraldata();
        $data['data']=$filedata->where('id',$id)->first();
        $session->setFlashdata('page', 'admin/pages/administration/edit_pages');
        return view('admin/dashboard',$data);
    }
    public function response_message(){
        $dataModel = new Contact();
        $update_data = [
            'response'   => $this->request->getVar('response'),
            'status'   => 'Visited and Replied',
        ];
        $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
        $dataModel->update($this->request->getVar('record_id'),$update_data);
        //send email to $this->request->getVar('response_email')
        $emailModel = new MailTemplate();
        $dataModel = new AboutModel();
        // $about_data = $dataModel->first();
        $message_content=$emailModel->where('type','contact')->first();
        $message_content=$message_content['mail_template'];
        $message_content=str_replace("##BODY##", ''.$this->request->getVar('response'),  $message_content);

        $to = $this->request->getVar('response_email');
        
        $subject = 'Response for your Enquiries';
        
        $email = \Config\Services::email();
        $email->setTo($to);
        $email->setFrom('wangzin53@gmail.com', 'Response from Tshewang Tenzin');
        
        $email->setSubject($subject);
        $email->setMessage($message_content);
        if ($email->send()) 
		{
            echo 'Email successfully sent';
        } 
		else 
		{
            $data = $email->printDebugger();
            print_r($data);
        }
        //return redirect()->to('/dashboard');
    }
    
    public function manage_songs(){
        $session = session();
        $filedata = new Songs();
        $data=$this->getgeneraldata();
        $data['page_data']=$filedata->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/manage_songs');
        return view('admin/dashboard',$data);
    }
    
    public function update_songs(){
        $dataModel = new Songs();
        $update_data = [
            'category' => $this->request->getVar('cateogry'),
            'name'   => $this->request->getVar('name'),
            'song'   => $this->request->getVar('song'),
            'name1'   => $this->request->getVar('name1'),
            'song1'   => $this->request->getVar('song1'),
            'songpath'   => $this->request->getVar('songpath'),
            
        ];
        if($this->request->getVar('action_type')=="add"){
            $update_data = $update_data +['created_at' => date('Y-m-d h:i:sa')];
            $dataModel->insert($update_data);
        }
        if($this->request->getVar('action_type')=="edit"){
            $update_data = $update_data +['updated_at' => date('Y-m-d h:i:sa')];
            $dataModel->update($this->request->getVar('record_id'),$update_data);
        }
        return redirect()->to('admininistration/manage_songs');
    }
    public function delete_songs(){
        $dataModel = new Songs();
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/manage_songs');
    }
    
    public function edit_songs($id){
        $session = session();
        $filedata = new Songs();
        $data=$this->getgeneraldata();
        $data['data']=$filedata->where('id',$id)->first();
        $session->setFlashdata('page', 'admin/pages/administration/edit_songs');
        return view('admin/dashboard',$data);
    }
    
    public function loadcomment(){
        $session = session();
        $filedata = new Comment();
        $data=$this->getgeneraldata();
        $data['data']=$filedata->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/comments_on_songs');
        return view('admin/dashboard',$data);
    }
    public function delete_commentsonsont(){
        $dataModel = new Comment();
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/loadcomment');
    }
    function get_registration_details(){
        $session = session();
        $filedata = new Registration();
        $data=$this->getgeneraldata();
        $data['data']=$filedata->findAll();
        $session->setFlashdata('page', 'admin/pages/administration/registrationdetails');
        return view('admin/dashboard',$data);
    }
    
    public function delete_registration(){
        $dataModel = new Registration();
        $dataModel->delete($this->request->getVar('record_id'));
        return redirect()->to('admininistration/get_registration_details');
    }
    
}

