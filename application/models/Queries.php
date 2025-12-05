<?php
class Queries extends CI_Model{
    public function getRoles(){
        $roles=$this->db->get('tbl_roles');
        if($roles->num_rows()>0){
            return $roles->result();
        }
        return [];
    }
    public function insertAdmin($data){
        return $this->db->insert('tbl_user',$data);

    }
    public function adminExist($email,$password){
        $chkAdmin=$this->db->where(['email'=>$email,'password'=>$password])
                      ->get('tbl_user');
        if($chkAdmin->num_rows()> 0){
            return $chkAdmin->row();

        }
        return false;

    }
    
    public function getByEmail($email) {
    return $this->db->get_where('tbl_user', ['email' => $email])->row();
}
public function insertCollege($data){
    return $this->db->insert('tbl_college',$data);

}

public function getColleges(){
    $query=$this->db->get('tbl_college');
    if($query->num_rows() > 0){
        return $query->result();
    }
    return [];
}

public function insertCoadmin($data){
    return $this->db->insert('tbl_user',$data);

}

public function insertStudent($data){
    return $this->db->insert('tbl_student',$data);

}

public function viewAllColleges(){
    $this->db->select(['tbl_user.user_id','tbl_user.username',
    'tbl_user.email','tbl_user.gender','tbl_college.college_id','tbl_college.collegename',
    'tbl_college.branch','tbl_roles.role_name']);
    $this->db->from('tbl_college');
    $this->db->join('tbl_user','tbl_college.college_id = tbl_user.college_id');
    $this->db->join('tbl_roles','tbl_roles.role_id = tbl_user.role_id');
    $users=$this->db->get();
    return $users->result();


}

public function getStudents($college_id){
    $this->db->select(['tbl_college.college_id','tbl_college.collegename',
    'tbl_student.id','tbl_student.email','tbl_student.gender','tbl_student.course',
    'tbl_student.studentname']);
    $this->db->from('tbl_student');
    $this->db->join('tbl_college','tbl_college.college_id = tbl_student.college_id');
    $student=$this->db->get();
    return $student->result();
}

public function getStudentRecord($student_id){
    $this->db->select(['tbl_college.college_id','tbl_college.collegename',
    'tbl_student.id','tbl_student.email','tbl_student.gender','tbl_student.course',
    'tbl_student.studentname']);
    $this->db->from('tbl_student');
    $this->db->join('tbl_college','tbl_college.college_id = tbl_student.college_id');
    $student=$this->db->get();
    return $student->row();
}



}
?>