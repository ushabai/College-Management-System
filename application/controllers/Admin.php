<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function dashboard(){
         $this->load->model('queries');
         $collegeUsers=$this->queries->viewAllColleges();
      
         $this->load->view("dashboard",['collegeUsers'=>$collegeUsers]);
        
    }

    public function __construct(){
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect("Welcome/login");
        }
    }

    public function addCollege(){
        $this->load->view('addCollege');
        
    }

    public function createCollege(){
        $this->form_validation->set_rules('collegename','College Name','required');
        $this->form_validation->set_rules('branch','Branch','required');
        if($this->form_validation->run()){
            $data=$this->input->post();
            $this->load->model('queries');
            if($this->queries->insertCollege($data)){
                $this->session->set_flashdata('message','College Added Successfully');

            }
            else{
                $this->session->set_flashdata('message','Failed to Add College');

            }
            return redirect("admin/addCollege");
        }
        else{
            $this->addCollege();
        }

    }

    public function createCoadmin(){
        $this->form_validation->set_rules('username','User Name','required');
        $this->form_validation->set_rules('college_id','College Name','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('gender','Gender','required');
        $this->form_validation->set_rules('role_id','Role','required');
        $this->form_validation->set_rules('password','Password','required');
        $this->form_validation->set_rules('confpwd','Password Confirm','required');
        
        if($this->form_validation->run()){
            $data=$this->input->post();
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $this->load->model('queries');
            if($this->queries->insertCoadmin($data)){
                $this->session->set_flashdata('message','Co Admin Added Successfully');

            }
            else{
                $this->session->set_flashdata('message','Failed to Add Co Admin');

            }
            return redirect("admin/addCoadmin");
            
            

        }
        else{
            $this->addCoadmin();
            
        }
    }

    public function addStudent(){
         $this->load->model('Queries');
        $colleges = $this->Queries->getColleges(); 
        $this->load->view('addStudent',['colleges'=>$colleges]);
        
    }

    public function addCoadmin()
{
    
    $this->load->model('Queries');

    $data['colleges'] = $this->Queries->getColleges(); 
    $data['roles']    = $this->Queries->getRoles();    
    $this->load->view('addCoadmin', $data);
}

public function createStudent(){
        $this->form_validation->set_rules('studentname','Student Name','required');
        $this->form_validation->set_rules('college_id','College Name','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('gender','Gender','required');
        $this->form_validation->set_rules('course','Course','required');
        if($this->form_validation->run()){
            $data=$this->input->post();
            $this->load->model('queries');
            if($this->queries->insertStudent($data)){
                $this->session->set_flashdata('message','Student Added Successfully');

            }
            else{
                $this->session->set_flashdata('message','Failed to Add Student');

            }
            return redirect("admin/addStudent");
            


        }
        else{
            $this->addStudent();

        }

}

public function viewStudents($college_id){
    $this->load->model('queries');
    $students=$this->queries->getStudents($college_id);
    $this->load->view('viewStudents',['students'=> $students]);
}

public function editStudent($student_id){
    $this->load->model('queries');
    $colleges=$this->queries->getColleges();
    $studentInfo=$this->queries->getStudentRecord($student_id);
   
    $this->load->view('editStudent',['colleges'=>$colleges,'studentInfo'->$studentInfo]);
}




   
}
?>