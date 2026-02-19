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

        
	<link href="https://fonts.googleapis.com/css?family=Quicksand:300,400,500,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700" rel="stylesheet">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="<?php echo base_url();?>assest/admin/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    </head>
    <body class="hold-transition skin-blue layout-top-nav" onload="createCaptcha()">
        <div class="wrapper">
            <div class="content-wrapper">
                <header class="main-header bg-aqua-gradient">
                    <nav class="navbar navbar-static-top bg-aqua-gradient text-center">
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <img class="img-lg" src="<?php echo base_url();?>images/<?=$abouts['logo']?>" width="100">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <span>
                                <br>
                                    Are you interested in exploring the exciting world of web development but don't know where to start? <br>
                                    Are you eager to acquire essential skills that could open doors to endless possibilities in the digital realm? <br>
                                    Well, I am here to help and guide to start your goal. Get registered and I will get back to you 
                                </span>
                            </div>
                           
                        </div>
                    </nav>
                    <!-- <div class="form-group row">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 bg-blue">
                            <label>
                                This program is initially built to provide basic starts and concepts on HTML, CSS and JavaScript to those students who have interest in web application development. 
                            </label>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 bg-green">
                            <label>
                            <br>
                                This program is basically designed to those students in grade 7 till 10. 
                                <br><br>
                            </label>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 bg-yellow">
                            <label>
                                You are required to have:<br>
                                1.  Laptop/ Desktop with internet connected <br>
                                2.  Statble Internet<br>
                                3.  Browser (Chrome) & Zoom installed in your pc<br>
                            </label>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 bg-red">
                            <label>
                                Following are the program details: <br>
                                1.  Start: 20th, Febaury, 2024. 7:00 PM - 8:30 PM<br>
                                2.  Excluding saturday and sunday.<br>
                                3.  End date depends on the content
                            </label>
                        </div>
                    </div> -->
                </header>
                <section class="content">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <label> Registration Form</label>
                        </div>
                        <div class="box-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    <form action="/submit_registration" method="post" enctype="multipart/form-data" id="submit_registration">
                                        <div class="form-group row">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> Full Name: <span Class="text-danger">*</span> </label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" id="name" onchange="remove_err('name')" name="name" class="form-control">
                                                        <span class="text-danger" id="name_err"></span>
                                                    </div>
                                                </div>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Contact No: <span Class="text-danger">*</span></label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="number" id="phone_no" onchange="remove_err('phone_no')" name="phone_no" class="form-control">
                                                        <span class="text-danger" id="phone_no_err"></span>
                                                    </div>
                                                </div>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Email: <span Class="text-danger">*</span> </label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" id="email" onchange="remove_err('email')" name="email" class="form-control">
                                                        <span class="text-danger" id="email_err"></span>
                                                    </div>
                                                </div>
                                                <label><u>If you are student</u></label>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">School & Dzongkhag : </label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" id="school" onchange="remove_err('school')" name="school" class="form-control">
                                                        <span class="text-danger" id="school_err"></span>
                                                    </div>
                                                </div>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Class: </label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <input type="text" id="class" onchange="remove_err('class')" name="class" class="form-control">
                                                        <span class="text-danger" id="class_err"></span>
                                                    </div>
                                                </div>
                                                
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Comment/Details: </label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <textarea id="comment" onchange="remove_err('comment')" name="comment" class="form-control"></textarea>
                                                        <span class="text-danger" id="comment_err"></span>
                                                    </div>
                                                </div>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Captcha: </label>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div id="captcha"></div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                                        <button type="button" class="regenerateCaptcha" style="width: 5rem;" onclick="createCaptcha()">
                                                            <i class="fas fa-redo"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="row form-control-static">
                                                    <label class="col-lg-4 col-md-4 col-sm-4 col-xs-12"></label>
                                                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                        <br><br>
                                                        <input type="text" id="captchaText" onchange="remove_err('captchaText')" name="captchaText" class="form-control" placeholder="Captcha Text">
                                                        <span style="color: red;" id="captchaText_err"></span>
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
            $('#submit_registration').submit();
        }
    }
    function validatedform(){
        let ret=true;
        if($("#name").val()==""){
            $("#name_err").html('Please mention your name');
            ret=false;
        }
        
        if($("#email").val()==""){
            $("#email_err").html('Please mention your email');
            ret=false;
        }
        if($("#phone_no").val()==""){
            $("#phone_no_err").html('Please mention your contact no  to contact you if we requred to');
            ret=false;
        }
       
        if($("#comment").val()==""){
            $("#comment_err").html('Please mention detials');
            ret=false;
        }
        if($('#captchaText').val()==""){
            $('#captchaText_err').html('Please enter Captcha text');
            ret=false;
        }
        if ($('#captchaText').val() != code) {
            $('#captchaText_err').html('Captcha text is not valid');
        } 
        return ret;
    }
    function remove_err(id){
        if($('#'+id).val()!=""){
            $('#'+id+'_err').html('');
        }
    }

    var code;
	function createCaptcha() {
		document.getElementById('captcha').innerHTML = "";
		var charsArray =
		"0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ@!#$%^&*";
		var lengthOtp = 6;
		var captcha = [];
		for (var i = 0; i < lengthOtp; i++) {
			//below code will not allow Repetition of Characters
			var index = Math.floor(Math.random() * charsArray.length + 1); //get the next character from the array
			if (captcha.indexOf(charsArray[index]) == -1)
				captcha.push(charsArray[index]);
			else i--;
		}
		var canvas = document.createElement("canvas");
		canvas.id = "captcha";
		canvas.width = 200;
		canvas.height = 50;
		var ctx = canvas.getContext("2d");
		ctx.font = "35px Georgia";
		ctx.padding ="12px"
		ctx.strokeText(captcha.join(""), 0, 30);
		canvas.style.letterSpacing = 5 + 'px';
		//storing captcha so that can validate you can save it somewhere else according to your specific requirements
		code = captcha.join("");
		document.getElementById("captcha").appendChild(canvas);
	}

    </script>
    <?php if(session()->getFlashdata('message')):?>
        <script>
            $('#acknowmsg').modal('show');
        </script>
    <?php endif;?>
        
</html>
