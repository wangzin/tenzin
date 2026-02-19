<section class="content-header">
  	<h1>
	    Home
	    <small>Website Settings</small>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-header with-border">
	    </div>
	    <div class="box-body">
    	 	<?php echo form_open('/admininistration/update_organization' , array('class' => 'form-horizontal validatable', 'enctype' => 'multipart/form-data','id'=>'proform'));?>
		    	<div class="form-group row">
		    		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 text-center">
		    			<div class="row form-control-static">
		    				<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Image: </label>
				        	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
				        		<img onerror="this.src='<?php echo base_url();?>images/Flag_of_Bhutan-1.gif'" src="<?php echo base_url();?>images/<?=$data['image'];?>" width="150" id="page_image1" class="img-text" align="left"> 
								<input class="pad" name="image" id="image" type="file"/>
				            </div>
		    			</div>
		    		</div>
		    		<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 ">
						<div class="row form-control-static">
							<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> Name: </label>
							<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
								<input type="text" name="org_name" value="<?=$data['org_name'];?>" id="org_name" class="form-control" />
							</div>
						</div>
						<div class="row form-control-static">
							<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Position Title: </label>
							<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
								<textarea name="mission" id="mission" class="form-control"><?=$data['mission'];?></textarea>
							</div>
						</div>	
						<div class="row form-control-static">
							<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Descrition: </label>
							<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
								<textarea name="vission" id="vission" class="form-control"><?=$data['vission'];?></textarea>
							</div>
						</div>	
						
						<!-- <div class="row form-control-static">
		    				<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12">Location map link (iFrame ->SRC): </label>
				        	<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                <textarea name="location_map" id="location_map" class="form-control"><?=$data['location_map'];?></textarea>
				            </div>
		    			</div>	 -->
		    		</div>
		    	</div> 
				<div class="row">
					<label class="col-lg-4 col-md-4 col-sm-4 col-xs-12"> Details: </label>
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<textarea name="description" id="description" class="form-control summernote"><?=$data['description'];?></textarea>
					</div>
				</div>
	          	<div class="row pull-right form-control-static">
		            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		              	<input type="hidden" name="imageid" value="<?=$data['image'];?>">
		              	<button class="btn btn-primary" id="submit" type="submit">Update</button>
					  	<a href="/dashboard"><button class="btn btn-warning" type="button">Cancel</button></a>
		            </div>
	          	</div>
	    	</form>
		</div>
	</div>
</section>
  	
