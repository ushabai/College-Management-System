<?php include("inc/header.php");?>
<div class="container">
    <h3>ADMIN DASHBOARD</h3>
    <?php  $username=$this->session->userdata('username');?>
    <h5>Welcome <?php echo $username;?></h5>
    <div class="row">
        <?php echo anchor("admin/addCollege",'ADD COLLEGE',['class'=>'btn btn-primary']);?>
    <?php echo anchor("admin/addCoadmin",'ADD COADMIN',['class'=>'btn btn-primary']);?>
    <?php echo anchor("admin/addStudent",'ADD STUDENT',['class'=>'btn btn-primary']);?>

    </div>
    <hr>
    <div class="row">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>College Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Gender</th>
                    <th>Branch</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>
            <?php if(count($collegeUsers)):?>
            <?php foreach($collegeUsers as $collegeUser):?>
                 <tr>
                    <td><?php echo $collegeUser->college_id;?></td>
                    <td><?php echo $collegeUser->collegename;?></td>
                    <td><?php echo $collegeUser->username;?></td>
                    <td><?php echo $collegeUser->email;?></td>
                    <td><?php echo $collegeUser->role_name;?></td>
                    <td><?php echo $collegeUser->gender;?></td>
                    <td><?php echo $collegeUser->branch;?></td>
                    <td>
                        <?php echo anchor('admin/viewStudents/'.$collegeUser->college_id,'VIEW STUDENTS',['class' => 'btn btn-sm btn-primary']); ?>
                    </td>

                   

                 </tr>
                 <?php endforeach;?>
                 <?php else:?>
                    <tr>
                        <td>No Records Found!</td>
                    </tr>
                    <?php endif;?>
            </tbody>


        </table>
    </div>
    
    </div>



<?php include("inc/footer.php");?>