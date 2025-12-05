<?php include("inc/header.php");?>
<div class="container">
    <h3>VIEW STUDENTS</h3>
    
   
    <hr>
    <div class="row">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>College Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Action</th>
                </tr>

            </thead>
            <tbody>
                 <?php if(count($students)):?>
            <?php foreach($students as $student):?>
                 <tr>
                  
                    <td><?php echo $student->studentname;?></td>
                    <td><?php echo $student->collegename;?></td>
                    <td><?php echo $student->email;?></td>
                    <td><?php echo $student->gender;?></td>
                    <td><?php echo $student->course;?></td>
                    <td>
                        <?php echo anchor('admin/editStudent/'.$student->id,'Edit',['class' => 'btn btn-sm btn-primary']); ?>
                    </td>
                     <td>
                        <?php echo anchor('admin/deleteStudent/'.$student->id,'Delete',['class' => 'btn btn-sm btn-danger']); ?>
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