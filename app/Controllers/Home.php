<?php

namespace App\Controllers;

use App\Models\AboutModel;
use App\Models\Contact;
use App\Models\Comment;
use App\Models\Registration;
use App\Models\Menu;
use App\Models\Sliders;
use App\Models\SubMenu;
use App\Models\UserModel;
use App\Models\Songs;

class Home extends BaseController
{
    public function index(){
        $data=$this->getgeneraldata();
        $sliders = new Sliders();
        $data['sliders'] = $sliders->findAll();
        $data['page_name'] = 'index';
        return view('public/index',$data);
    }
    public function test(){
        return view('test');
    }
    private function getgeneraldata(){
        $data=null;
        $dataModel = new AboutModel();
        $data['abouts'] = $dataModel->first();
        $menus = new Menu();
        $data['menus'] = $menus->findAll();
        $submenus = new SubMenu();
        $data['submenus'] = $submenus->findAll();
        return $data;
    }
    
    public function login(){
        $dataModel = new AboutModel();
        $data['abouts'] = $dataModel->first();
        return view('admin/login',$data);
    }

    public function userlogin(){
        $session = session();
        $userModel = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        $data = $userModel->where('email', $email)->first();
        if($data){
            if($data['status']!=1){
                $session->setFlashdata('message', 'This user is marked as inactive. Please contact system adminstrator');
                return redirect()->to('/login');
            }
            $pass = $data['password'];
            $authenticatePassword = password_verify($password, $pass);
            if($authenticatePassword){
                $ses_data = [
                    'id'                => $data['id'],
                    'user_name'         => $data['user_name'],
                    'email'             => $data['email'],
                    'role_id'           => $data['role_id'],
                    'contact_number'    => $data['contact_number'],
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            }else{
                $session->setFlashdata('message', 'Password is incorrect. Please provide correct password');
                return redirect()->to('/login');
            }
        }else{
            $session->setFlashdata('message', 'User doesnot exist against this user name. Please check and try again');
            return redirect()->to('/login');
        }
    }

    public function dashboard(){
        $session = session();
        $session->setFlashdata('page', 'admin/pages/dashboard_content');
        $dataModel = new AboutModel();
        $data['abouts'] = $dataModel->first();
        $contact = new Contact();
        $data['data'] = $contact->findAll();
        return view('admin/dashboard',$data);
    }
    
    public function password_change(){
        $session = session();
        $session->setFlashdata('page', 'admin/pages/change_password');
        return view('admin/dashboard');
    }
    
    public function validate_password($curr_pass=null){
        $session = session();
        $userModel = new UserModel();
        $data = $userModel->where('email', $session->get('email'))->first();
        $authenticatePassword = password_verify($curr_pass, $data['password']);
        if($authenticatePassword){
            return json_encode(true);
        }else{
            return json_encode(false);
        }
    }
    
    public function update_user_password(){
        $session = session();
        $dataModel = new UserModel();
        $dataModel->where('id',$session->get('id'))
        ->set('password', password_hash($this->request->getVar('confirm_password'),PASSWORD_DEFAULT))->update();
        $session->setFlashdata('message', 'Password is updated.Please logout and login back');
        return redirect()->to('/password_change');
    }

    public function profile(){
        $session = session();
        $userModel = new UserModel();
        $data['data']  = $userModel->where('id', $session->get('id'))->first();
        $session->setFlashdata('page', 'admin/pages/view_profile');
        return view('admin/dashboard',$data);
    }
    
    public function logout(){
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }

    public function savecontact(){
        $session = session();
        $dataModel = new Contact();
        if($this->request->getVar('name')!=null){
            $update_data = [
                'subject' => $this->request->getVar('subject'),
                'name'  => $this->request->getVar('name'),
                'contact'  => $this->request->getVar('contact'),
                'email'  => $this->request->getVar('email'),
                'details'  => $this->request->getVar('details'),
                'created_at' => date('Y-m-d h:i:sa'),
            ];
            $dataModel->insert($update_data);
            $session->setFlashdata('message', 'Your details is submitted successfully. Thank you');
        }       
        
        return redirect()->to('/');
    }
    public function songs(){
         $data=$this->getgeneraldata();
        $filedata = new Songs();
        $data['page_data']=$filedata->findAll();
        return view('public/songs',$data);
    }
    
    public function getsongtitle($id){
        $filedata = new Songs();
        $data=$filedata->where('category',$id)->select('id,name,name1')->findAll();
        echo json_encode($data);
    }
    public function loadsong($id){
        $filedata = new Songs();
        $data=$filedata->where('id',$id)->select('song,song1,songpath')->first();
        echo json_encode($data);
    }
    
    public function submit_comment(){
        $session = session();
        $dataModel = new Comment();
        if($this->request->getVar('name')!=null){
            $update_data = [
                'name'  => $this->request->getVar('name'),
                'email'  => $this->request->getVar('email'),
                'songcategoryid'  => $this->request->getVar('songcategoryid'),
                'songsumbitid'  => $this->request->getVar('songsumbitid'),
                'comment'  => $this->request->getVar('comment'),
                'created_at' => date('Y-m-d h:i:sa'),
            ];
            $dataModel->insert($update_data);
            $session->setFlashdata('message', 'Your feedback / comments has been submitted. Thank you for your coorporation');
        }       
        return redirect()->to('/songs');
    }

    public function registration(){
        $data=$this->getgeneraldata();
        $filedata = new Songs();
        $data['page_data']=$filedata->findAll();
        return view('public/registration',$data);
    }
    public function submit_registration(){
        $session = session();
        $dataModel = new Registration();
        if($this->request->getVar('name')!=null){
            $update_data = [
                'name'  => $this->request->getVar('name'),
                'email'  => $this->request->getVar('email'),
                'phone_no'  => $this->request->getVar('phone_no'),
                'school'  => $this->request->getVar('school'),
                'class'  => $this->request->getVar('class'),
                'comment'  => $this->request->getVar('comment'),
                'created_at' => date('Y-m-d h:i:sa'),
            ];
            $dataModel->insert($update_data);
            $session->setFlashdata('message', 'Your Registration details has been submitted. Thank you for your coorporation');
        }       
        return redirect()->to('/registration');
    }


}
