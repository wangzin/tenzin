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
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="<?php echo base_url();?>assest/admin/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    </head>
    <body class="hold-transition skin-blue layout-top-nav">
        <div class="wrapper">
            <div class="content-wrapper">
                <header class="main-header bg-aqua-gradient">
                    <nav class="navbar navbar-static-top bg-aqua-gradient text-center">
                    <img onerror="this.src='<?php echo base_url();?>images/Flag_of_Bhutan-1.gif'" 
                    width="400"
                    src="<?php echo base_url();?>images/logo.png" width="150" id="page_image1">
                    </nav>
                </header>
                <section class="">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <div class="form-group">
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Category: </label>
                                    <select name="categoryid" id="categoryid" class="form-control js-example-basic-single" onchange="getsongs('categoryid','select')">
                                        <option value=""> Select Category </option>
                                        <option value="English"> English </option>
                                        <option value="Dzongkha"> Dzongkha </option>
                                        <option value="Sharchop"> Sharchop </option>
                                        <option value="Khengkha"> Khengkha </option>
                                        <option value="Tibet"> Tibet </option>
                                        <option value="Lhosam"> Lhosam </option>
                                        <option value="Others"> Others </option>
                                    </select>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Song: </label>
                                    <select name="songsid" id="songsid" class="form-control js-example-basic-single" onchange="loadsong('songsid')">
                                        <option value=""> Select Song </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="box-body">
                            <div class="nav-tabs-custom">
                                <ul class="nav nav-tabs">
                                    <li class=""><a href="#roman" data-toggle="tab" aria-expanded="false">English/Roman</a></li>
                                    <li class="active"><a href="#dzinglhag" data-toggle="tab" aria-expanded="false">Dzongkha</a></li>
                                    <li class=""><a href="#comments" data-toggle="tab" aria-expanded="false">Comments</a></li>
                                    <li class="" id="audiofile" style="display:none">
                                        <audio id="audio" controls id="audioSource">
                                            <source id="audioSource" src="" type="audio/mp3"></source>
                                        </audio>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane" id="roman">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <span id="englishroman">
                                                    <b class="text-center">Lets Praise and worship to our Lord Jesus</b>
                                                    <p><br><br>
                                                        If you find any mistakes, Please do let us know through comment section. We will correct and update in the songs as soon as possible
                                                    </p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane active" id="dzinglhag">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <span id="dzongkha">
                                                    <b class="text-center">གཟི་བརྗིད་དང་གུས་ཞབས་ དུས་རྒྱུན་དུ་ ང་བཅས་ཀྱི་གཙོ་བོ་ཡེ་ཤུ་ལུ་ཕཱིལ་བར་ཤོག།། </b>
                                                    <p><br><br>
                                                    ག་དེམ་ཅིག་སྦེ་ དེབ་འདི་ནང་ འཛོལ་བ་དང་སྐྱོན་རེ་ཡོད་དེ་འབད་བ་ཅིན་ འདི་ཚུ་ང་བཅས་ལུ་བརྡ་ལན་མཛད་དེ་བཀའ་དྲིན་བསྐྱང་གནང་། 
                                                    </p>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="comments">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <form action="/submit_comment" method="post" enctype="multipart/form-data" id="submit_comment">
                                                    <div class="form-group row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                                            <div class="row form-control-static">
                                                                <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> Name: </label>
                                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                                    <input type="text" id="name" onchange="remove_err('name')" name="name" class="form-control">
                                                                    <span class="text-danger" id="name_err"></span>
                                                                </div>
                                                            </div>
                                                            <div class="row form-control-static">
                                                                <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Contact / Email: </label>
                                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                                    <input type="text" id="email" onchange="remove_err('email')" name="email" class="form-control">
                                                                    <span class="text-danger" id="email_err"></span>
                                                                </div>
                                                            </div>
                                                            <div class="row form-control-static">
                                                                <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Category: </label>
                                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                                    <select name="songcategoryid" id="songcategoryid" class="form-control" onchange="getsongs('songcategoryid','form')">
                                                                        <option value=""> Select Category </option>
                                                                        <option value="English"> English </option>
                                                                        <option value="Dzongkha"> Dzongkha </option>
                                                                        <option value="Sharchop"> Sharchop </option>
                                                                        <option value="Khengkha"> Khengkha </option>
                                                                        <option value="Tibet"> Tibet </option>
                                                                        <option value="Lhosam"> Lhosam </option>
                                                                    </select>
                                                                    <span class="text-danger" id="songcategoryid_err"></span>
                                                                </div>
                                                            </div>
                                                           <div class="row form-control-static">
                                                                <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Song: </label>
                                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                                    <select name="songsumbitid" id="songsumbitid" class="form-control js-example-basic-single">
                                                                        <option value=""> Select Song </option>
                                                                    </select>
                                                                    <span class="text-danger" id="songsumbitid_err"></span>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="row form-control-static">
                                                                <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Comment/Feedback: </label>
                                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                                    <textarea id="comment" onchange="remove_err('comment')" name="comment" class="form-control"></textarea>
                                                                    <span class="text-danger" id="comment_err"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div> 
                                                    <div class="row pull-right">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                            <button class="btn btn-primary"  onclick="submitform()" type="button">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="modal modal-default" id="acknowmsg">
                    <div class="modal-dialog modal-lg" style="background: linear-gradient(109deg, #12df6e, #0ed1ca);">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(109deg, #12df6e, #0ed1ca);">
                                <h4 class="modal-title text-white">Knowledgement</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span></button>
                            </div>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <label class="text-white">
                                        <?= session()->getFlashdata('message') ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="row pull-right">
                                <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                                    <button type="button" data-dismiss="modal" aria-label="Close">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
    <script>
    $('.js-example-basic-single').select2({
        placeholder: 'Select an option'
    });

    function getsongs(id,type){
        if(type=="select"){
            $('#songsid').empty();
        }
        else{
            $('#songsumbitid').empty();
        }
        $.ajax({
            'url': 'getsongtitle/'+$('#'+id).val(),
            'type': 'GET',
            'dataType': 'json',
            // 'data': {
            // 	'complainId' : $('#complain').val()
        	// },
            'success': function(subCompalinBeanList){         
            	var appendText='';
            	$.each(subCompalinBeanList, function (key, data) {
             		appendText = appendText+"<option value='"+data.id+"'>"+data.name+"("+data.name1+")</option>";
             	});
             	var add ="<option value=''>Select Song</option>"+appendText;
                if(type=="select"){
                    $('#songsid').append(add);
                }
                else{
                    $('#songsumbitid').append(add);
                }
                },
                'error':function(status,reason,other){
             	   alert('status:'+status+', error:'+reason+',other:'+other);
                }
        });
    }
    
    function loadsong(id){
        $.ajax({
            'url': 'loadsong/'+$('#'+id).val(),
            'type': 'GET',
            'dataType': 'json',
            'success': function(data){    
                $('#englishroman').html(data.song);
                $('#dzongkha').html(data.song1);
                var audio = $("#audio");   
                if(data.songpath!=null && data.songpath!=""){
                    $('#audiofile').show();
                    $("#audioSource").attr("src", data.songpath);
                    /****************/
                    audio[0].pause();
                    audio[0].load();//suspends and restores all audio element
                    //audio[0].play(); changed based on Sprachprofi's comment below
                    audio[0].oncanplaythrough = audio[0].play();
                    
                }else{
                    $('#audiofile').hide();
                    audio[0].pause();
                    audio[0].load();//suspends and restores all audio element
                }
            },
            'error':function(status,reason,other){
                alert('status:'+status+', error:'+reason+',other:'+other);
            }
        });
    }
    function submitform(){
        if(validatedform()){
            $('#submit_comment').submit();
        }
    }
    function validatedform(){
        let ret=true;
        if($("#name").val()==""){
            $("#name_err").html('Please mention your name');
            ret=false;
        }
        
        if($("#email").val()==""){
            $("#email_err").html('Please mention your contact no / email to contact you if we requred to');
            ret=false;
        }
        if($("#comment").val()==""){
            $("#comment_err").html('Please mention detials');
            ret=false;
        }
        return ret;
    }
    function remove_err(id){
        if($('#'+id).val()!=""){
            $('#'+id+'_err').html('');
        }
    }
    </script>
    <?php if(session()->getFlashdata('message')):?>
        <script>
            $('#acknowmsg').modal('show');
        </script>
    <?php endif;?>
        
</html>
