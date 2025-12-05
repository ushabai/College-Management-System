<?php include("inc/header.php"); ?>

<div class="container">
    <?php echo form_open("admin/updateStudent", ['class' => 'form-horizontal']); ?>
    <?php if($message=$this->session->flashdata('message')):?>
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-dismissible alert-success">
                    <?php echo $message;?>
                </div>

            </div>
        </div>
        <?php endif;?>
    
    <h3>EDIT STUDENT</h3>
    <hr>

    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Student Name</label>
                <div class="col-md-9">
                    <?php echo form_input([
                        'name' => 'studentname',
                        'class' => 'form-control',
                        'placeholder' => 'Student Name',
                        'value' => set_value('studentname',$studentInfo->studentname)
                    ]); ?>
                    <?php echo form_error('studentname'); ?>
                </div>
            </div>
        </div>
    </div>


    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">College Name</label>
                  <select name="college_id" class="col-md-9">
                    <option value=<?php echo $studentInfo->college_id;?>><?php echo $studentInfo->collegename;?></option>
                    <?php if(!empty($colleges)):?>
                        <?php foreach($colleges as $college):?>
                             <option value=<?php echo $college ->college_id;?>>
                                <?php echo $college->collegename;?></option>
                        <?php endforeach;?>
                    <?php endif;?>
                       
                        
                            
                   </select>
                   
                </div>
            </div>
            <div class="col-md-6">
                 <?php echo form_error('college_id','<div class="text-danger">','</div>'); ?>
            </div>
        </div>
   

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Gender</label>
                <div class="col-md-9">
                    <select class="form-control" name="gender">
                        <option value=<?php echo $studentInfo ->gender?>><?php echo $studentInfo ->gender?></option>
                        <option value="male"   <?php echo set_select('gender','male'); ?>>Male</option>
                        <option value="female" <?php echo set_select('gender','female'); ?>>Female</option>
                         <option value="other"  <?php echo set_select('gender','other');  ?>>Other</option>
                    </select>
                   <span class="text-danger"><?php echo form_error('gender'); ?></span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Email</label>
                <div class="col-md-9">
                    <?php echo form_input([
                        'name' => 'email',
                        'class' => 'form-control',
                        'placeholder' => 'Email',
                        'value' => set_value('email',$studentInfo->email)
                    ]); ?>
                    <?php echo form_error('email'); ?>
                </div>
            </div>
        </div>
    </div>

    
    

    


<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="col-md-3 control-label">Course</label>
            <div class="col-md-9">
                <?php echo form_input([
                    'name' => 'course',
                    'class' => 'form-control',
                    'placeholder' => 'Course',
                    'value'=>set_value('email',$studentInfo->course)
                ]); ?>
                <span class="text-danger">
                    <?php echo form_error('course'); ?>
                </span>
            </div>
        </div>
    </div>
</div>


<button type="submit" class="btn btn-primary">ADD</button>
<?php echo anchor("Welcome", "Back", ['class' => 'btn btn-secondary']); ?>

<?php echo form_close(); ?>
</div>

<?php include("inc/footer.php"); ?>

