<?php include("inc/header.php"); ?>

<div class="container">
    <?php echo form_open("Welcome/adminSignup", ['class' => 'form-horizontal']); ?>
    <?php if($message=$this->session->flashdata('message')):?>
        <div class="row">
            <div class="col-md-6">
                <div class="alert alert-dismissible alert-success">
                    <?php echo $message;?>
                </div>

            </div>
        </div>
        <?php endif;?>
    
    <h3>ADMIN REGISTRATION</h3>
    <hr>

    <!-- Username -->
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

    <!-- Email -->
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

    <!-- Gender -->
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

    <!-- Role -->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Role</label>
                <div class="col-md-9">
                    <select class="form-control" name="role_id">
                        <option value="">Select</option>

                        <?php if (count($roles)): ?>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?php echo $role->role_id; ?>">
                                    <?php echo $role->role_name; ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php echo form_error('role_id'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Password -->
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
                    <?php echo form_error('password'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirm Password -->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label">Confirm</label>
                <div class="col-md-9">
                    <?php echo form_password([
                        'name' => 'confpwd',
                        'class' => 'form-control',
                        'placeholder' => 'Password Again'
                    ]); ?>
                    <?php echo form_error('confpwd'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <button type="submit" class="btn btn-primary">REGISTER</button>
    <a href="<?php echo base_url('Welcome'); ?>" class="btn btn-secondary">BACK</a>

    <?php echo form_close(); ?>
</div>

<?php include("inc/footer.php"); ?>
