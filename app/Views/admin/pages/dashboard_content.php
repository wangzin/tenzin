<section class="content-header">
  	<h1>
	    Home
        <?php if(session()->get('role_id') === "1"): ?>
	        <small>Enquiries From Contact Form</small>
        <?php endif;?>
        <?php if(session()->get('role_id') ==2): ?>
            <small>Complaint/Grievance</small>
        <?php endif;?>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-body">
	    	<div class="row">
	        	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?php if(session()->get('role_id') === "1"): ?>
                    <table id="data_table" class="table table-bordered table-striped" width="100%">
			            <thead>
			              <tr>
			                <th>Sl#</th>
			                <th>Name</th>
			                <th>Subject</th>
			                <th>Contact No</th>
			                <th>Email</th>
			                <th>Status</th>
			                <th>Created At</th>
			                <th>Action</th>
			              </tr>
			            </thead>
			            <tbody>
		            	 	<?php if($data!=null && sizeof($data)>0){ 
								foreach($data as $i=> $dat): ?>
								<tr>
									<td><?=$i+1?></td>
									<td> <?php echo $dat['name'];?> </td>
									<td> <?php echo $dat['subject'];?> </td>
									<td> <?php echo $dat['contact'];?> </td>
									<td> <?php echo $dat['email'];?> </td>
									<td> <?php echo $dat['status'];?> </td>
									<td> <?php echo $dat['created_at'];?> </td>
									<td>
										<button type="button" class="btn btn-info btn-block" onclick='showedit(<?=json_encode($dat)?>)'><i class="fa fa-eye"></i> View</button>
										<button type="button" class="btn btn-danger btn-block" onclick='delete_records(<?php echo $dat['id'];?>,"<?php echo $dat['name'];?>")'><i class="fa fa-trash"></i> Delete</button>
									</td>
								</tr>
			               	<?php endforeach; }?>
			            </tbody>
			        </table>
                <?php endif;?>
			    </div>
			</div>
		</div>
	</div>
</section>
<div class="modal modal-default" id="adddesignationid">
  	<div class="modal-dialog modal-lg">
    	<div class="modal-content">
			<?php echo form_open('admininistration/response_message' , array('class' => 'form-horizontal validatable','id'=>'update_complain', 'enctype' => 'multipart/form-data'));?>
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Details</h4>
				</div>
				<div class="modal-body">
                    <div class="form-group">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Subejct: </label>
							<span id="subject"></span>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Name: </label>
							<span id="name"></span>
						</div>
			        </div>
                    <div class="form-group">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Contact No: </label>
							<span id="contact"></span>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Email: </label>
							<span id="email"></span>
                            <input type="hidden" name="response_email" id="response_email">
						</div>
					</div>
                    
                    <div class="form-group">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Details: </label>
							<span id="details"></span>
						</div>
					</div>
                    <div class="form-group">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Response: </label>
                            <input type="hidden" name="record_id" id="record_id">
                            <textarea name="response" id="response" onchange="remove_err('response')" class="form-control summernote"></textarea>
                            <span id="response_err" class="text-danger"></span>
						</div>
					</div>
                    <div class="modal-footer ">
                        <div class="form-group pull-right">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                <button class="btn btn-success " type="button" onclick="reply_complaint()"> <i class="fa fa-check"></i> Reply</button>
                                <button type="button" class="btn btn-warning pull-right" data-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                            </div>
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
			<?php echo form_open('/admininistration/delete_message' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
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
 	function showedit(data){
        $('#record_id').val(data.id);
        $('#cid').html(data.cid);
        $('#name').html(data.name);
        $('#contact').html(data.contact);
        $('#email').html(data.email);
        $('#response_email').val(data.email);
        
        $('#subject').html(data.subject);
 		$('#details').html(data.details);
		$('#adddesignationid').modal('show');
 	}
	
	function delete_records(id,name){
		$('#delete_record_id').val(id);
		$('#person_name').html(name);
		$('#deleterecordid').modal('show');
	}
    function reply_complaint(){
        if($('#response').val()==""){
            $('#response_err').html('Please provide response details');
        }else{
            $('#update_complain').submit();
        }
    }
    function remove_err(id){
        if($('#'+id).val()!=""){
            $('#'+id+'_err').html('');
        }
    }
  
</script>
  	
