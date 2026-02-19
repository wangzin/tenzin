<header class="main-header">
    <a href="/dashboard" class="logo">
      <span class="logo-mini"><?=$abouts['org_name']?></span>
      <span class="logo-lg"><b><?=$abouts['org_name']?></b></span>
    </a>
    <nav class="navbar navbar-static-top">
      <a href="" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="<?php echo base_url();?>images/user.png" class="user-image" alt="User Image">
                <?php if(session()->get('user_name') !=null): ?>
                    <?= session()->get('user_name'); ?>
                <?php endif;?>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                <img src="<?php echo base_url();?>images/user.png" class="img-circle" alt="User Image">
                <p>
                    <?php if(session()->get('user_name') !=null): ?>
                        <?= session()->get('user_name'); ?>
                    <?php endif;?>
                </p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="/profile" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                    <a href="/logout" class="btn btn-default btn-flat">Logout</a>
                </div>
                <div class="pull-right" style="padding-top: 12px;">
                    <a href="/password_change" style="padding-right: 70px; padding-left: 83px;" class="btn btn-default btn-flat bg-teal">Change Password</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
