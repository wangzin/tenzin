<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?=$abouts['org_name']?></title>
        <link rel="icon" href="<?php echo base_url();?>images/<?=$abouts['logo']?>" type="image/x-icon" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/bower_components/bootstrap/dist/css/bootstrap.min.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/bower_components/font-awesome/css/font-awesome.min.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/bower_components/Ionicons/css/ionicons.min.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/bower_components/jvectormap/jquery-jvectormap.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/dist/css/AdminLTE.min.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" />
        <link rel="stylesheet" href="<?php echo base_url();?>assest/admin/dist/css/skins/_all-skins.min.css" />
        <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assest/admin/summernote/summernote-lite.css"/>
        <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

        <script src="<?php echo base_url();?>assest/admin/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
         <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
        <?=  $this->include('admin/includes/header.php');?>
        <?=  $this->include('admin/includes/sidebar.php');?>
            <div class="content-wrapper">
                <?php if(session()->getFlashdata('page')):?>
                    <?= $this->include(session()->getFlashdata('page')); ?>
                <?php endif;?>
            </div>
        </div>
    </body>
    <script src="<?php echo base_url();?>assest/admin/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/fastclick/lib/fastclick.js"></script>
    <script src="<?php echo base_url();?>assest/admin/dist/js/adminlte.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/chart.js/Chart.js"></script>
    <script src="<?php echo base_url();?>assest/admin/dist/js/pages/dashboard2.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/bower_components/datatables.net/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>assest/admin/dist/js/demo.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>assest/admin/summernote/summernote-lite.js"></script>
    <script>
        $(function () {
            $('#example1').DataTable()
            $('#example2').DataTable({
                'paging'      : true,
                'lengthChange': false,
                'searching'   : false,
                'ordering'    : true,
                'info'        : true,
                'autoWidth'   : false
            });
            $('.summernote').summernote({
                height:300
            });
        });
        setTimeout(function() {
            $('.responseMessage').fadeOut('slow');
        }, 10000);
        function remove_error(id){
            if($('#'+id).val()!=""){
                $('#'+id+'_err').html('');
                $('#'+id+'_error').html('');
            }
        }
      </script>
</html>
