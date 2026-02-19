<aside class="main-sidebar">
    <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
            <li class="active" id="dashboardId">
                <a href="/dashboard">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            <?php if(session()->get('role_id') ==1): ?>
            <li>
                <a href="/admininistration/manage_files">
                    <i class="fa fa-laptop"></i>
                    <span>Upload Files</span>
                </a>
            </li>
            <li>
                <a href="/admininistration/manage_pages">
                    <i class="fa fa-laptop"></i>
                    <span>Pages</span>
                </a>
            </li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-laptop"></i>
                    <span>Menu & Sub Menus</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a href="/admininistration/manage_menu"><i class="fa fa-angle-double-right"></i>
                        <span>Menu</span></a>
                    </li>
                    <li>
                        <a href="/admininistration/manage_submenu"><i class="fa fa-angle-double-right"></i>
                        <span>Sub Menu</span></a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="/admininistration/manage_sliders">
                    <i class="fa fa-laptop"></i>
                    <span>Manage Sliders</span>
                </a>
            </li>
            <li class="treeview">
                <a href="#">
                    <i class="fa fa-laptop"></i>
                    <span>About</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a href="/admininistration/abouts"><i class="fa fa-angle-double-right"></i>
                        <span>Logo & Contacts</span></a>
                    </li>
                    <li>
                        <a href="/admininistration/organization"><i class="fa fa-angle-double-right"></i>
                        <span>Profile</span></a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="/admininistration/manage_songs">
                    <i class="fa fa-laptop"></i>
                    <span>Add Songs</span>
                </a>
            </li>
            <li>
                <a href="/admininistration/get_registration_details">
                    <i class="fa fa-laptop"></i>
                    <span>Registration</span>
                </a>
            </li>
            <?php endif;?>
        </ul>
    </section>
</aside>