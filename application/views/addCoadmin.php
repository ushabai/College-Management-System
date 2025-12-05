<?php include("inc/header.php"); ?>

<div class="container">
    <?php echo form_open("admin/createCoadmin", ['class' => 'form-horizontal']); ?>
    <?php if($message=$this->session->flashdata('message')):?>
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-dismissible alert-success">
                    <?php echo $message;?>
                </div>

            </div>
        </div>
        <?php endif;?>
    
    <h3>ADD COADMIN</h3>
    <hr>

    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Username</label>
                <div class="col-md-9">
                    <?php echo form_input([
                        'name' => 'username',
                        'class' => 'form-control',
                        'placeholder' => 'Username',
                        'value' => set_value('username')
                    ]); ?>
                    <?php echo form_error('username'); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">College Name</label>
                  <select name="college_id" class="col-md-9">
                    <option value="">Select</option>
                    <?php if(!empty($colleges)):?>
                        <?php foreach($colleges as $college):?>
                             <option value="<?php echo $college ->college_id;?>">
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
                <label class="col-md-3 control-label">Email</label>
                <div class="col-md-9">
                    <?php echo form_input([
                        'name' => 'email',
                        'class' => 'form-control',
                        'placeholder' => 'Email',
                        'value' => set_value('email')
                    ]); ?>
                    <?php echo form_error('email'); ?>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Gender</label>
                <div class="col-md-9">
                    <select class="form-control" name="gender">
                        <option value="">Select</option>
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
            <label class="col-md-3 control-label">Role</label>
            <div class="col-md-9">
                <select class="form-control" name="role_id">
                    <option value="">Select</option>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role->role_id; ?>">
                                <?php echo $role->role_name; ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <span class="text-danger">
                    <?php echo form_error('role_id'); ?>
                </span>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="col-md-3 control-label">Password</label>
            <div class="col-md-9">
                <?php echo form_password([
                    'name' => 'password',
                    'class' => 'form-control',
                    'placeholder' => 'Password'
                ]); ?>
                <span class="text-danger">
                    <?php echo form_error('password'); ?>
                </span>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label class="col-md-3 control-label">Password Again</label>
            <div class="col-md-9">
                <?php echo form_password([
                    'name' => 'confpwd',
                    'class' => 'form-control',
                    'placeholder' => 'Password Again'
                ]); ?>
                <span class="text-danger">
                    <?php echo form_error('confpwd'); ?>
                </span>
            </div>
        </div>
    </div>
</div>


<button type="submit" class="btn btn-primary">REGISTER</button>
<?php echo anchor("Welcome", "Back", ['class' => 'btn btn-secondary']); ?>

<?php echo form_close(); ?>
</div>

<?php include("inc/footer.php"); ?>

