<section class="content-header">
  	<h1>
	    Home
	    <small>Website Settings >> Manage Songs</small>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-header with-border">
        <button type="button" class="btn btn-primary pull-right" onclick="showaddDesignation()"> <i class="fa fa-plus"></i> Add new</button>
        <button type="button" class="btn btn-success pull-right" onclick="loadcomment()"> <i class="fa fa-comments"></i> Comments</button>
	    </div>
	    <div class="box-body">
	    	<div class="row">
	        	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
	        		<table id="data_table" class="table table-bordered table-striped" width="100%">
			            <thead>
			              <tr>
			                <th>Sl#</th>
			                <th>Category</th>
			                <th>Title</th>
			                <th>Title1</th>
							<th>Created At</th>
							<th>Action</th>
			              </tr>
			            </thead>
			            <tbody>
		            	 	<?php if($page_data!=null && sizeof($page_data)>0){ 
								foreach($page_data as $i=> $dat): ?>
								<tr>
									<td><?=$i+1?></td>
									<td> <?php echo $dat['category'];?> </td>
									<td> <?php echo $dat['name'];?> </td>
									<td> <?php echo $dat['name1'];?> </td>
									<td> <?php echo $dat['created_at'];?> </td>
									<td>
										<button type="button" class="btn btn-info btn-block" onclick='showedit(<?php echo $dat["id"]?>)'><i class="fa fa-edit"></i>Edit</button>
										<button type="button" class="btn btn-danger btn-block" onclick="delete_records('<?php echo $dat['id']?>','<?php echo $dat['name']?>')"><i class="fa fa-times"></i>Delete</button>
									</td>
								</tr>
			               	<?php endforeach; }?>
			            </tbody>
			        </table>
			    </div>
			</div>
		</div>
	</div>
</section>
<div class="modal modal-default" id="adddesignationid">
  	<div class="modal-dialog modal-lg">
    	<div class="modal-content">
			<?php echo form_open('/admininistration/update_songs' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Details</h4>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Cateogry: </label>
							<select name="cateogry" id="cateogry" class="form-control">
                                <option value=""> select </option>
                                <option value="English"> English </option>
                                <option value="Dzongkha"> Dzongkha </option>
                                <option value="Sharchop"> Sharchop </option>
                                <option value="Khengkha"> Khengkha </option>
                                <option value="Tibet"> Tibet </option>
                                <option value="Lhosam"> Lhosam </option>
								<option value="Others"> Others </option>
                            </select>
							<span class="text-danger" id="cateogry_err"></span>
						</div>
					</div>
  				 	<div class="form-group">
			            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Title: </label>
							<input type="text" name="name" id="name" class="form-control" onclick="remove_err('name')">
							<span class="text-danger" id="name_err"></span>
						</div>
			        </div>
					<div class="form-group">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Song: </label>
							<textarea name="song" id="song" rows="5" class="form-control summernote"></textarea>
							<span class="text-danger" id="song_err"></span>
						</div>
					</div>
					<div class="form-group">
			            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Title: </label>
							<input type="text" name="name1" id="name1" class="form-control" onclick="remove_err('name')">
							<span class="text-danger" id="name1_err"></span>
						</div>
			        </div>
					<div class="form-group">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Song: </label>
							<textarea name="song1" id="song1" rows="5" class="form-control summernote"></textarea>
							<span class="text-danger" id="song1_err"></span>
						</div>
					</div>
				</div>
				<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<label>Song Path: </label>
						<input type="text" name="songpath" id="songpath" class="form-control" onclick="remove_err('name')">
						<span class="text-danger" id="songpath_err"></span>
					</div>
				</div>
				<div class="modal-footer">
					<div class="row pull-right">
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<input type="hidden" name="action_type" id="action_type">
							<input type="hidden" name="record_id" id="record_id">
							<button class="btn btn-success" type="submit"> <i class="fa fa-edit"></i> Save</button>
						</div>
					</div>
				</div>
			</form>
      	</div>
  	</div>
</div>

<div class="modal modal-default" id="deleterecordid">
  	<div class="modal-dialog modal-lg">
    	<div class="modal-content">
			<?php echo form_open('/admininistration/delete_songs' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Confirmation</h4>
				</div>
				<div class="modal-body">
  				 	<div class="form-group">
					   	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						   	<label>Are you sure you wish to delete record for <span id="person_name"></span> </label>
						</div>
			        </div>
				</div>
				<div class="modal-footer">
					<div class="row">
						<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
							<input type="hidden" name="record_id" id="delete_record_id">
							<button class="btn btn-success pull-right" type="submit"> <i class="fa fa-check"></i> Yes</button>
							<button type="button" class="btn btn-warning pull-right" data-dismiss="modal"><i class="fa fa-times"></i> No</button>
						</div>
					</div>
				</div>
			</form>
      	</div>
  	</div>
</div>
<script type="text/javascript">
	$(function () {
		$('#data_table').DataTable({
			'paging'      : true,
			'lengthChange': true,
			'searching'   : true,
			'ordering'    : true,
			'info'        : true,
			'autoWidth'   : true,
			'scrollX'   :true
		});
	});
	function showaddDesignation(){
		$('#name').val('');
		$('#record_id').val('');
		$('#action_type').val('add');
		$('#unitdetails').show();
		$('#adddesignationid').modal('show');
	}
	
 	function loadcomment(){
		window.location='/admininistration/loadcomment/';
 	}
	function showedit(data){
		window.location='/admininistration/edit_songs/'+data;
 	}
	function delete_records(id,name){
		$('#delete_record_id').val(id);
		$('#person_name').html(name);
		$('#deleterecordid').modal('show');
	}
  
</script>
  	
