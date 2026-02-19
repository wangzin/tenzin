<!DOCTYPE HTML>
<html>
<?= 
    $this->include('public/includes/header.php');
?>
<body onload="createCaptcha()">
	<div id="colorlib-page">
		<div class="container-wrap">
            <?= 
                $this->include('public/includes/nav.php');
            ?>
            <div id="colorlib-main">
                <?= $this->include('public/pages/'.$page_name.'.php');?>
            </div>
        </div>
    </div>
    <?= $this->include('public/includes/footer.php');?>
</body>
</html>
