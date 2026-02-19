<section class="content-header">
  	<h1>
	    Home
	    <small>Website Settings >> Edit SubMenu</small>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-body">
            <?php echo form_open('/admininistration/update_submenu' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
                <div class="form-group">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Menu Name: </label>
                        <select name="menu_id" id="menu_id" class="form-control">
                            <option value=""> select </option>
                            <?php foreach($menus as $i=> $menu): ?>
                                <option value="<?=$menu['id']?>"> <?=$menu['name']?> </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="text-danger" id="menu_id_err"></span>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Sub Menu Title: </label>
                        <input type="text" name="name" id="name" value="<?=$data['name']?>" class="form-control" onclick="remove_err('name')">
                        <span class="text-danger" id="name_err"></span>
                    </div>
                </div>
                <div class="form-group" id="menu_image">
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <img onerror="this.src='<?php echo base_url();?>images/Flag_of_Bhutan-1.gif'" src="<?php echo base_url();?>images/submenu/<?=$data['image'];?>" width="150" id="page_image1" class="img-text" align="left"> 
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        <br><br>
                        <input type="checkbox" name="delete_image" id="delete_image"> Delete Image
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Change Image: </label>
                        <input class="pad" name="image" id="image" type="file"/>
                    </div>
                </div>
                
                <div class="form-group" id="menu_details">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <label>Description: </label>
                        <textarea name="description" id="description" rows="5" class="form-control summernote">
                        <?=$data['description']?>
                        </textarea>
                        <span class="text-danger" id="description_err"></span>
                    </div>
                </div>
                <div class="row pull-right">
                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                        <input type="hidden" name="action_type" value="edit" id="action_type">
                        <input type="hidden" name="record_id" value="<?=$data['id']?>" id="record_id">
                        <input type="hidden" name="imageid" value="<?=$data['image']?>" id="imageid">
                        <button class="btn btn-success" type="submit"> <i class="fa fa-edit"></i> Save</button>
                    </div>
                </div>
			</form>
		</div>
	</div>
</section>
<script>
    $(function() {
        $('#menu_id').val('<?=$data['menu_id']?>');
    });
    
</script>