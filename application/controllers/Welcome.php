<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('welcome_message');
	}
	public function adminRegister(){
		$this->load->model('queries');
		$roles=$this->queries->getRoles();
		
		$this->load->view('register',['roles'=>$roles]);
	}
public function adminSignup()
{
    
    $this->load->library('form_validation');
    $this->load->model('Queries');


    $this->form_validation->set_rules('username', 'Username', 'trim|required');
    $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    $this->form_validation->set_rules('gender', 'Gender', 'required|in_list[male,female,other]');
    $this->form_validation->set_rules('role_id', 'Role', 'required|integer');
    $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
    $this->form_validation->set_rules('confpwd', 'Password Confirmation', 'required|matches[password]');

    if ($this->form_validation->run() === TRUE) {

        
        $username = $this->input->post('username', TRUE);
        $email    = $this->input->post('email', TRUE);
        $gender   = $this->input->post('gender', TRUE);
        $role_id  = $this->input->post('role_id', TRUE);
        $password = $this->input->post('password', TRUE);

        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        
        $data = [
            'username' => $username,
            'email'    => $email,
            'gender'   => $gender,
            'role_id'  => $role_id,
            'password' => $hashedPassword,
        ];


        if ($this->Queries->insertAdmin($data)) {
            $this->session->set_flashdata('message', 'Admin Saved Successfully');
        } else {
            $this->session->set_flashdata('message', 'Failed to Save Admin!');
        }

        
        return redirect("Welcome/adminRegister");

    } else {
        
        $data['roles'] = $this->Queries->getRoles();
        $this->load->view('register', $data);
    }
}

 public function login(){
    if($this->session->userdata('user_id'))
        return redirect("admin/dashboard");
	$this->load->view('login');
 }

 public function signin()
{
    $this->form_validation->set_rules('email','Email','required|valid_email|trim');
    $this->form_validation->set_rules('password','Password','required|trim');

    if ($this->form_validation->run()) {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE); 

        $this->load->model('Queries');
        $userExist = $this->Queries->getByEmail($email);

        if ($userExist && password_verify($password, $userExist->password)) {
            $sessionData = [
                'user_id'  => $userExist->user_id,
                'username' => $userExist->username,
                'email'    => $userExist->email,
                'role_id'  => $userExist->role_id,
            ];
            $this->session->set_userdata($sessionData);
            redirect("admin/dashboard");
            return;
        } else {
            $this->session->set_flashdata("message","Email or Password is Incorrect!");
            return redirect("Welcome/login");
        }
    } else {
        $this->login();
        return;
    }
}


public function logout() {
    $this->session->sess_destroy();
    return redirect("Welcome/login");
}


}
