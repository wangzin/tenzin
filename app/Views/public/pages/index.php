<section id="colorlib-hero" class="js-fullheight" data-section="home">
    <div class="flexslider js-fullheight">
        <ul class="slides">
            <?php foreach($sliders as $i=> $slider):?>
                <li style="background-image: url(<?php echo base_url();?>images/sliders/<?=$slider['image'];?>);">
                    <div class="overlay"></div>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3 col-md-pull-3 col-sm-12 col-xs-12 js-fullheight slider-text">
                                <div class="slider-text-inner js-fullheight">
                                    <div class="desc">
                                        <h1 class="bg-success"><?=$slider['name']?></h1>
                                        <h2 class="bg-success"><?=$slider['description']?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="colorlib-about" data-section="about">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-12">
                <div class="row row-bottom-padded-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="col-md-12">
                        <div class="about-desc">
                            <h2 class="colorlib-heading">Who Am I?</h2>
                            <p><?=$abouts['vission']?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 animate-box" data-animate-effect="fadeInLeft">
                        <a href"#"" onclick="showmessage('For the intersted ones, i also guide and teach in development and for the first time I trained last year IT student of JNEC in laravel framewok of PHP')" >
                            <div class="services color-1">
                                <span class="icon2"><i class="icon-device-desktop"></i></span>
                                <h3> Training</h3>
                                <p></p>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 animate-box" data-animate-effect="fadeInRight">
                        <a href"#"" onclick="showmessage('I was developing and designing various web application and website according to user reqirement')" >
                            <div class="services color-2" >
                                <span class="icon2"><i class="icon-globe-outline"></i></span>
                                <h3>Web Design</h3>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 animate-box" data-animate-effect="fadeInTop">
                        <a href"#"" onclick="showmessage('I have been working in MySQL and MariaDB untill now and could solve every business problem for both complax and simple')">
                            <div class="services color-3">
                                <span class="icon2"><i class="icon-data"></i></span>
                                <h3>DBMS</h3>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 animate-box" data-animate-effect="fadeInBottom">
                        <a href"#"" onclick="showmessage('I Aslo developed desktop application and in progress of mobile application development for both IOS and android')">
                            <div class="services color-4">
                                <span class="icon2"><i class="icon-phone3"></i></span>
                                <h3>Application</h3>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                        <div class="hire">
                            <h2>I am happy to let know you know <br>that 20+ projects done sucessfully!</h2>
                            <nav id="colorlib-main-menu" role="navigation" class="navbar">
				                <div id="navbar" >
                                <a href="#" class="btn-hire" data-nav-section="contact">Hire me</a>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section class="colorlib-services" data-section="services">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">What I do?</span>
                <h2 class="colorlib-heading">Here are some of my expertise</h2>
            </div>
        </div>
        <div class="row row-pt-md">
            <div class="col-md-4 text-center animate-box">
                <div class="services color-1">
                    <span class="icon">
                        <i class="icon-bulb"></i>
                    </span>
                    <div class="desc">
                        <h3>Innovative Ideas</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center animate-box">
                <div class="services color-2">
                    <span class="icon">
                        <i class="icon-data"></i>
                    </span>
                    <div class="desc">
                        <h3>Software</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center animate-box">
                <div class="services color-3">
                    <span class="icon">
                        <i class="icon-phone3"></i>
                    </span>
                    <div class="desc">
                        <h3>Application</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center animate-box">
                <div class="services color-4">
                    <span class="icon">
                        <i class="icon-layers2"></i>
                    </span>
                    <div class="desc">
                        <h3>Graphic Design</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center animate-box">
                <div class="services color-5">
                    <span class="icon">
                        <i class="icon-data"></i>
                    </span>
                    <div class="desc">
                        <h3>Software</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-center animate-box">
                <div class="services color-6">
                    <span class="icon">
                        <i class="icon-phone3"></i>
                    </span>
                    <div class="desc">
                        <h3>Application</h3>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> 

<div id="colorlib-counter" class="colorlib-counters" style="background-image: url(images/cover_bg_1.jpg);" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="colorlib-narrow-content">
        <div class="row">
        </div>
        <div class="row">
            <div class="col-md-3 text-center animate-box">
                <span class="colorlib-counter js-counter" data-from="0" data-to="309" data-speed="5000" data-refresh-interval="50"></span>
                <span class="colorlib-counter-label">Cups of coffee</span>
            </div>
            <div class="col-md-3 text-center animate-box">
                <span class="colorlib-counter js-counter" data-from="0" data-to="356" data-speed="5000" data-refresh-interval="50"></span>
                <span class="colorlib-counter-label">Projects</span>
            </div>
            <div class="col-md-3 text-center animate-box">
                <span class="colorlib-counter js-counter" data-from="0" data-to="30" data-speed="5000" data-refresh-interval="50"></span>
                <span class="colorlib-counter-label">Clients</span>
            </div>
            <div class="col-md-3 text-center animate-box">
                <span class="colorlib-counter js-counter" data-from="0" data-to="10" data-speed="5000" data-refresh-interval="50"></span>
                <span class="colorlib-counter-label">Partners</span>
            </div>
        </div>
    </div>
</div>
-->
<section class="colorlib-skills" data-section="skills">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">My Specialty</span>
                <h2 class="colorlib-heading animate-box">My Skills</h2>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                <p>The Big Oxmox advised her not to do so, because there were thousands of bad Commas, wild Question Marks and devious Semikoli, but the Little Blind Text didn’t listen. She packed her seven versalia, put her initial into the belt and made herself on the way.</p>
            </div> -->
            <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="progress-wrap">
                    <h3>Photoshop</h3>
                    <div class="progress">
                        <div class="progress-bar color-1" role="progressbar" aria-valuenow="45"
                        aria-valuemin="0" aria-valuemax="100" style="width:45%">
                        <span>45%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>Javascript & jQuery</h3>
                    <div class="progress">
                        <div class="progress-bar color-2" role="progressbar" aria-valuenow="90"
                        aria-valuemin="0" aria-valuemax="100" style="width:90%">
                        <span>90%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="progress-wrap">
                    <h3>HTML5</h3>
                    <div class="progress">
                        <div class="progress-bar color-3" role="progressbar" aria-valuenow="90"
                        aria-valuemin="0" aria-valuemax="100" style="width:90%">
                        <span>90%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>CSS</h3>
                    <div class="progress">
                        <div class="progress-bar color-4" role="progressbar" aria-valuenow="90"
                        aria-valuemin="0" aria-valuemax="100" style="width:90%">
                        <span>90%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="progress-wrap">
                    <h3>PHP (Codeignitor, Laravel, Lumen)</h3>
                    <div class="progress">
                        <div class="progress-bar color-5" role="progressbar" aria-valuenow="80"
                        aria-valuemin="0" aria-valuemax="100" style="width:80%">
                        <span>80%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>JAVA (Spring MVC, Spring boot, Strut)</h3>
                    <div class="progress">
                        <div class="progress-bar color-6" role="progressbar" aria-valuenow="80"
                        aria-valuemin="0" aria-valuemax="100" style="width:80%">
                        <span>80%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>DBMS (MySQL & Mariadb)</h3>
                    <div class="progress">
                        <div class="progress-bar color-10" role="progressbar" aria-valuenow="95"
                        aria-valuemin="0" aria-valuemax="100" style="width:95%">
                        <span>95%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>Linux Admin</h3>
                    <div class="progress">
                        <div class="progress-bar color-7" role="progressbar" aria-valuenow="70"
                        aria-valuemin="0" aria-valuemax="100" style="width:70%">
                        <span>70%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>Server Management</h3>
                    <div class="progress">
                        <div class="progress-bar color-8" role="progressbar" aria-valuenow="60"
                        aria-valuemin="0" aria-valuemax="100" style="width:60%">
                        <span>60%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="progress-wrap">
                    <h3>Shared Hosting</h3>
                    <div class="progress">
                        <div class="progress-bar color-9" role="progressbar" aria-valuenow="85"
                        aria-valuemin="0" aria-valuemax="100" style="width:85%">
                        <span>85%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="colorlib-education" data-section="education">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <h2 class="colorlib-heading animate-box">Education</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                <div class="fancy-collapse-panel">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingOne">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Bachelor's Degree - Computer science and Mathematics
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><b>Sherubtse College, Royal University Of Bhutan</b> </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p>06/2010 - 07/2013  Trashigang, Bhutan</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingTwo">
                                <h4 class="panel-title">
                                    <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">High School (BHSEC - Science with Mathematic)
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                <div class="panel-body">
                                    <div class="col-md-6">
                                        <p><b>Baylling Higher Secondary School, Royal Government Of Bhutan</b> </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p>02/2008 - 11/2009   Trashiyangtse, Bhutan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="headingThree">
                                <h4 class="panel-title">
                                    <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Junior High school (BCSE- General)
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                <div class="panel-body">
                                    <div class="col-md-6">
                                        <p><b>Baylling Higher Secondary School, Royal Government Of Bhutan</b> </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p>02/2006 - 11/2007   Trashiyangtse, Bhutan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="colorlib-experience" data-section="experience">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">Experience</span>
                <h2 class="colorlib-heading animate-box">Work Experience</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="timeline-centered">
                    <article class="timeline-entry animate-box" data-animate-effect="fadeInLeft">
                    <div class="timeline-entry-inner">

                        <div class="timeline-icon color-1">
                            <i class="icon-pen2"></i>
                        </div>

                        <div class="timeline-label">
                            <h2><a href="#">New Edge Technologies Private Limited, Thimphu, Bhutan</a> <span>03/2020 - Present </span></h2>
                            <p>
                                New Edge Technologies Private Limited is an IT system integrator registered under the Companies Act of the Kingdom of Bhutan. 
                                Company offer end-to-end IT solutions covering all components of IT infrastructure and systems – software applications, hardware, networking, OS, database and security.
                                <br>
                                During my stay, i was leading the software department in developing and delivering various government applications and other internal systems for the company. 
                                <br> <strong>Followng are some of the major project which i was leading and involved in.</strong>

                            </p>
                            <div class="row">
                                <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                                    <div class="fancy-collapse-panel">
                                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading1">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#esperinece1" aria-expanded="true" aria-controls="esperinece1">
                                                            <i class="fa fa-user-graduate"></i> Education Management Information system (EMIS)
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="esperinece1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="heading1">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> The system for Ministry of Education and Skill Development to collect students, teachers, schools,
                                                                    academics, school performance, headquarters and ministry, projection and indicator, mess and other education
                                                                    related information in Bhutan.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> PHP, Laravel, Lumen, MySQL, Vue.js, HTML, CSS, JavaScript, Micro Services, External API
                                                                        Integration. The system is developed in the micro services architecture.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> Ubuntu, MariaDB, Database clusters with Max Scale, Nginx, HA proxy.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Ministry of Education and Skill Development, Bhutan
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer & Team Lead
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b>https://systems.education.gov.bt/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading3">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                                        <i class="fa fa-home-user"></i> Common customer Database Management (CCDB)
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse3" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading3">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> System to record various types of customers for organization. Those customer details will be then consumed by other internal system through API
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> : PHP, Laravel,vue.js, MySQL, HTML, CSS, JavaScript.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> Ubuntu, MariaDB, Nginx.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Royal Insurance of Bhutan (RICLB), Thimphu, Bhutan.
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Project Manager/ Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b> internal application accessing through IP
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading4">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                                        <i class="fa fa-university"></i> Non-Formal Education Management Information System (NFE)
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse4" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading4">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> Web application to manage information for Non-Formation Education under Ministry of Education and
                                                                        Skill Development. System is use to collect Courses and Program Center information, Instructor information, workflow
                                                                        process for Open new centers, instructor leaves and many other related information.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> PHP, Laravel, MySQL, HTML, CSS, JavaScript.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> Ubuntu, MariaDB, Database clusters with Max Scale, Nginx, HA proxy.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Department of Adult and Higher Education, Ministry of Education and Skill Development, Bhutan
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b>https://nfemis.education.gov.bt/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading5">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                                        <i class="fa fa-user-alt-slash"></i> Develop of Websites (Newedge & DCS)
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse5" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading5">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> Company website to display related information.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> PHP, Laravel, MySQL, HTML, CSS, JavaScript.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> Ubuntu, MariaDB, Nginx.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>New Edge Technologies Private Limited,, Bhutan.
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b> https://www.newedge.bt/ & https://www.dcs.bt/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </article>


                    <article class="timeline-entry animate-box" data-animate-effect="fadeInRight">
                    <div class="timeline-entry-inner">
                        <div class="timeline-icon color-2">
                            <i class="icon-pen2"></i>
                        </div>
                        <div class="timeline-label">
                        <h2><a href="#">NGN Private Limited, Thimphu, Bhutan</a> <span>10/2015 - 03/2020 </span></h2>
                            <p>
                            NGN was established in Thimphu in the year 1993. It is the first and leading IT company in Bhutan which has grown into a large spectrum of information technology service provider over the years in the country
                                <br>
                                I started my carrier from NGN. Learned Java and Struts framework during my initial service and later on involved in development and implementation of various government projects.
                                <br> <strong>Followng are some of the major project which i was involved in.</strong>

                            </p>
                            <div class="row">
                                <div class="col-md-12 animate-box" data-animate-effect="fadeInLeft">
                                    <div class="fancy-collapse-panel">
                                        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading6">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#esperinece6" aria-expanded="true" aria-controls="esperinece6">
                                                            <i class="fa fa-business-time"></i> Upgradation of Government to Citizen services (G2C)<br> - Business Licensing System
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="esperinece6" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="heading6">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> Technology upgradation of business licensing system for Bhutan from struts framework to spring
                                                                    framework. System is used for collecting and monitoring information for business license owners, changing their
                                                                    information, business expansion/upgradation, renewal and many more related services.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> Java, Spring MVC, MySQL, HTML, CSS, JavaScript, External API Integration
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> CentOs, MySql, Jboss, Ldap.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b> Ministry of Economic Affairs, Bhutan
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b> https://www.citizenservices.gov.bt/Moea/public/index/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading7">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse7" aria-expanded="false" aria-controls="collapse7">
                                                        <i class="fa fa-hammer"></i> Upgradation of Government to Citizen services (G2C) <br> 
                                                        - Construction Development Board
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse7" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading7">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> Technology upgradation of system for construction development board from struts framework to
                                                                    spring framework. System is used for collecting, monitoring acquiring certificate for different levels of contractors in
                                                                    Bhutan
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> :  Java, Spring MVC, MySQL, HTML, CSS, JavaScript, External API Integration.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> CentOs, MySql, Jboss, Ldap.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Construction Development Board (CDB), Bhutan.
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b> https://www.citizenservices.gov.bt/cdb/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading8">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse8" aria-expanded="false" aria-controls="collapse8">
                                                        <i class="fa fa-plane-departure"></i> Development and Implementation of Pilot Licensing system
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse8" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading8">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> : System to obtain license of Pilot, ATC, AMEL in Bhutan. Applicant need to apply for the license along
                                                                    with all required documents, the responsible person from BCAA will verify and approve and printed to issue license.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> Java, Spring MVC, MySQL, HTML, CSS, JavaScript, External API Integration.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> CentOs, MySql, Jboss.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Bhutan Civil Aviation Authority (BCAA)
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Senior Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b>https://www.bcaa.gov.bt/pel/
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="panel panel-default">
                                                <div class="panel-heading" role="tab" id="heading9">
                                                    <h4 class="panel-title">
                                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse9" aria-expanded="false" aria-controls="collapse9">
                                                            <i class="fa fa-users"></i> Enhancement of G2C <br>- Business Licensing system and construction Development board
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="collapse9" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading9">
                                                    <div class="panel-body">
                                                        <div class="col-md-12">
                                                            <ul>
                                                                <li>
                                                                    <b>Description:</b> Enhancement of Business licensing system and Construction development Board (CDB) under government to Citizen services.
                                                                </li>
                                                                <li>
                                                                    <b>Development Technologies:</b> Java, Strut, MySQL, HTML, CSS, JavaScript, External API Integration.
                                                                </li>
                                                                <li>
                                                                    <b>Deployment Technologies:</b> CentOs, MySql, Jboss, Ldap.
                                                                </li>
                                                                <li>
                                                                    <b>Procuring Agency: </b>Ministry of Economic Affairs and Construction development board, Bhutan
                                                                </li>
                                                                <li>
                                                                    <b>Position Held: </b>Developer
                                                                </li>
                                                                <li>
                                                                    <b>Access Link: </b>https://www.citizenservices.gov.bt
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </article>

                    <article class="timeline-entry animate-box" data-animate-effect="fadeInLeft">
                    <div class="timeline-entry-inner">
                        <div class="timeline-icon color-3">
                            <i class="icon-pen2"></i>
                        </div>
                        <div class="timeline-label">
                            <h2><a href="#">Freelancer</a> </h2>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading10">
                                    <h4 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse10" aria-expanded="false" aria-controls="collapse10">
                                            <i class="fa fa-wifi-3 text-info"></i> Development of BT Support System <br> Toll free Call support system for Bhutan Telecom Limited
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse10" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading10">
                                    <div class="panel-body">
                                        <div class="col-md-12">
                                            <ul>
                                                <li>
                                                    <b>Description:</b> Customer support in Bhutan use by group of agents through toll free number 1600. It is integrated with Avaya to connect call to agent in system, where they will capture all issue related information from customer. System also manages customer support for Email and SMS. 
                                                </li>
                                                <li>
                                                    <b>Development Technologies:</b> PHP, CodeIgniter 4, MySQL, HTML, CSS, JavaScript.
                                                </li>
                                                <li>
                                                    <b>Deployment Technologies:</b> Nginx Server.
                                                </li>
                                                <li>
                                                    <b>Procuring Agency: </b>Bhutan Telecom Limited, Bhutan.
                                                </li>
                                                <li>
                                                    <b>Position Held: </b>Full-stack Developer
                                                </li>
                                                <li>
                                                    <b>Access Link: </b>Internal application access through ip
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading10">
                                    <h4 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse13" aria-expanded="false" aria-controls="collapse10">
                                            <i class="fa fa-plus-circle text-danger"></i> Development of REDCROSS <br> application for registration of members in Redcross
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse13" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading10">
                                    <div class="panel-body">
                                        <div class="col-md-12">
                                            <ul>
                                                <li>
                                                    <b>Description:</b> System to collect volunteer information (volunteer for the time of urgency such as first case, natural disasters and other) in Bhutan by Bhutan red cross society
                                                </li>
                                                <li>
                                                    <b>Development Technologies:</b> PHP, CodeIgniter, MySQL, HTML, CSS, JavaScript.
                                                </li>
                                                <li>
                                                    <b>Deployment Technologies:</b> Shared Hosting.
                                                </li>
                                                <li>
                                                    <b>Procuring Agency: </b>Bhutan Red Cross, Bhutan.
                                                </li>
                                                <li>
                                                    <b>Position Held: </b>Fullstack Developer
                                                </li>
                                                <li>
                                                    <b>Access Link: </b>https://brcsap.com/
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading11">
                                    <h4 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse11" aria-expanded="false" aria-controls="collapse11">
                                            <i class="fa fa-shopping-cart text-success"></i> Development of Gawashop <br>- e-commerce web application
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse11" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading11">
                                    <div class="panel-body">
                                        <div class="col-md-12">
                                            <ul>
                                                <li>
                                                    <b>Description:</b> ecommerce we application where customers can create orders, place and deliver orders .
                                                </li>
                                                <li>
                                                    <b>Development Technologies:</b> PHP, CodeIgniter, MySQL, HTML, CSS, JavaScript.
                                                </li>
                                                <li>
                                                    <b>Deployment Technologies:</b> Shared Hosting.
                                                </li>
                                                <li>
                                                    <b>Procuring Agency: </b>Gawa shop, Bhutan
                                                </li>
                                                <li>
                                                    <b>Position Held: </b>Fullstack Developer
                                                </li>
                                                <li>
                                                    <b>Access Link: </b>https://gawashop.bt/
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab" id="heading12">
                                    <h4 class="panel-title">
                                        <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                            <i class="fa fa-object-ungroup"></i> Other Websites and Application
                                        </a>
                                    </h4>
                                </div>
                                <div id="collapse12" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading12">
                                    <div class="panel-body">
                                        <div class="col-md-12">
                                            <ul>
                                                <li>
                                                    <b>https://hnccministry.ca/</b>
                                                </li>
                                                <li>
                                                    <b>https://www.bhutantrustfund.bt/</b>
                                                </li>
                                                <li>
                                                    <b>http://wangduedraktshang.com/</b>
                                                </li>
                                                <li>
                                                    <b>https://hotelparkthimphu.com/</b>
                                                </li>
                                                <li>
                                                    <b>https://bhutanpigments.com/</b>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </article>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section class="colorlib-work" data-section="work">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <span class="heading-meta">My Work</span>
                <h2 class="colorlib-heading animate-box">Recent Work</h2>
            </div>
        </div>
        <div class="row row-bottom-padded-sm animate-box" data-animate-effect="fadeInLeft">
            <div class="col-md-12">
                <p class="work-menu"><span><a href="#" class="active">Graphic Design</a></span> <span><a href="#">Web Design</a></span> <span><a href="#">Software</a></span> <span><a href="#">Apps</a></span></p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="project" style="background-image: url(images/img-1.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 01</a></h3>
                            <span>Website</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="project" style="background-image: url(images/img-2.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 02</a></h3>
                            <span>Animation</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInTop">
                <div class="project" style="background-image: url(images/img-3.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 03</a></h3>
                            <span>Illustration</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInBottom">
                <div class="project" style="background-image: url(images/img-4.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 04</a></h3>
                            <span>Application</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="project" style="background-image: url(images/img-5.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 05</a></h3>
                            <span>Graphic, Logo</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 animate-box" data-animate-effect="fadeInRight">
                <div class="project" style="background-image: url(images/img-6.jpg);">
                    <div class="desc">
                        <div class="con">
                            <h3><a href="work.html">Work 06</a></h3>
                            <span>Web Design</span>
                            <p class="icon">
                                <span><a href="#"><i class="icon-share3"></i></a></span>
                                <span><a href="#"><i class="icon-eye"></i> 100</a></span>
                                <span><a href="#"><i class="icon-heart"></i> 49</a></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 animate-box">
                <p><a href="#" class="btn btn-primary btn-lg btn-load-more">Load more <i class="icon-reload"></i></a></p>
            </div>
        </div>
    </div>
</section> -->

<section class="colorlib-blog" data-section="blog">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <h2 class="colorlib-heading">TRAINING AND CERTIFICATES</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="blog-entry">
                    <a href="#" class="blog-img"><img src="<?php echo base_url();?>images/training/micro.JPG" class="img-responsive" alt="HTML5 Bootstrap Template by colorlib.com"></a>
                    <div class="desc">
                        <span><small>11/2022 </small> | <small> Training</small> </span>
                        <h3><a href="#">Micro Services</a></h3>
                        <p>Completed a month course of micro service training through online by mindmap consultant provided by DITT</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 animate-box" data-animate-effect="fadeInRight">
                <div class="blog-entry">
                    <a href="#" class="#"><img src="<?php echo base_url();?>images/training/devops.JPG" class="img-responsive" alt="HTML5 Bootstrap Template by colorlib.com"></a>
                    <div class="desc">
                        <span><small>April 2020 </small> | <small> DevOps </small> </span>
                        <h3><a href="#">DevOps</a></h3>
                        <p>Completed a month course of DevOps Implementation and functions provided by DITT at Techpark</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 animate-box" data-animate-effect="fadeInLeft">
                <div class="blog-entry">
                    <a href="#" class="blog-img"><img src="<?php echo base_url();?>images/training/hac.JPG" class="img-responsive" alt="HTML5 Bootstrap Template by colorlib.com"></a>
                    <div class="desc">
                        <span><small>2019,2020,2022 </small> | <small> Hackathon </small></span>
                        <h3><a href="#">Hackathon</a></h3>
                        <p>Won Hackathon in 2019 and 2020 by the team JNEC where I was main developer. Participated in same team in 2022</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="colorlib-contact" data-section="contact">
    <div class="colorlib-narrow-content">
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-md-pull-3 animate-box" data-animate-effect="fadeInLeft">
                <h2 class="colorlib-heading">Contact Me</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-5">
                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="fa fa-envelope-circle-check"></i>
                    </div>
                    <div class="colorlib-text">
                        <p><a href="#"><?=$abouts['email']?></a></p>
                    </div>
                </div>

                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="icon-map"></i>
                    </div>
                    <div class="colorlib-text">
                        <p><?=$abouts['address']?></p>
                    </div>
                </div>

                <div class="colorlib-feature colorlib-feature-sm animate-box" data-animate-effect="fadeInLeft">
                    <div class="colorlib-icon">
                        <i class="icon-phone"></i>
                    </div>
                    <div class="colorlib-text">
                        <p><a href="#"><?=$abouts['contact']?></a></p>
                    </div>
                </div>
            </div>
            <style>
            #captcha {
                border-radius: 5px;
                border: 1px solid gainsboro;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            </style>
            <div class="col-md-7 col-md-push-1">
                <div class="row">
                    <div class="col-md-10 col-md-offset-1 col-md-pull-1 animate-box" data-animate-effect="fadeInRight">
                        <form action="/public_page/savecontact" method="post" enctype="multipart/form-data" id="submit_contact">
                            <div class="form-group">
                                <input type="text" id="name" onchange="remove_err('name')" name="name" class="form-control" placeholder="Name">
                                <span style="color: red;" id="name_err"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" id="contact" onchange="remove_err('contact')" name="contact" class="form-control" placeholder="Contact">
                                <span style="color: red;" id="contact_err"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" id="email" onchange="remove_err('email')" name="email" class="form-control" placeholder="Email">
                                <span style="color: red;" id="email_err"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" id="subject" onchange="remove_err('subject')" name="subject" class="form-control" placeholder="Subject">
                                <span style="color: red;" id="subject_err"></span>
                            </div>
                            <div class="form-group">
                                <textarea name="details" id="details" onchange="remove_err('details')" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
                                <span style="color: red;" id="details_err"></span>
                            </div>
                            <div class="form-group">
                                <label>Captcha</label>
			                    <br>
                                <div class="col-lg-8 col-md-8">
                                    <div id="captcha"></div>
                                </div>
                                <div class="col-lg-4 col-md-4">
                                    <button class="regenerateCaptcha" type="button" style="width: 5rem;" onclick="createCaptcha()">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </div>
                                <br><br>
                                <input type="text" id="captchaText" onchange="remove_err('captchaText')" name="captchaText" class="form-control" placeholder="Captcha Text">
                                <span style="color: red;" id="captchaText_err"></span>
                            </div>
                            <div class="form-group">
                                <input type="button" onclick="submit_contact()" class="btn btn-primary btn-send-message" value="Send Message">
                            </div>
                        </form>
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

<div class="modal modal-default" id="respectivemsg" style="padding-top: 100px">
    <div class="modal-dialog modal-lg" style="background: linear-gradient(109deg, #12df6e, #0ed1ca);">
        <div class="modal-body">
            <div class="form-group">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <label class="text-white">
                        <span id="respomsg"></span>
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

<script>
//captcha implemented in 21/01/2024
    function submit_contact(){
        if(validate_form()){
            $('#submit_contact').submit();
        }
    }
    function validate_form(){
        let ret=true;
        if($('#subject').val()==""){
            $('#subject_err').html('Please enter subject of your complain');
            ret=false;
        }
        if($('#contact').val()==""){
            $('#contact_err').html('Please enter your contact');
            ret=false;
        }
        if($('#name').val()==""){
            $('#name_err').html('Please enter name');
            ret=false;
        }
        if($('#contact').val()==""){
            $('#contact_err').html('Please enter contact number');
            ret=false;
        }
        
        if($('#details').val()==""){
            $('#details_err').html('Please enter details of the complain');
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
    function showmessage(emssage){
        $('#respomsg').html(emssage);
        $('#respectivemsg').modal('show');
    }
</script>
