<section class="content-header">
  	<h1>
	    Home
	    <small>Enquiries From Contact Form</small>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-body">
	    	<div class="row">
	        	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
	        		<table id="data_table" class="table table-bordered table-striped" width="100%">
			            <thead>
			              <tr>
			                <th>Sl#</th>
			                <th>Name</th>
			                <th>Subject</th>
			                <th>Contact No</th>
			                <th>Email</th>
			                <th>Details</th>
			                <th>Created At</th>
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
									<td> <?php echo $dat['details'];?> </td>
									<td> <?php echo $dat['created_at'];?> </td>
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
			<?php echo form_open('#' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Complain Details</h4>
				</div>
				<div class="modal-body">
                    <div class="form-group">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
							<label>Subejct: </label>
							<span id="subject"></span>
						</div>
			        </div>
					<div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>CID: </label>
							<span id="cid"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Name: </label>
							<span id="name"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Contact No: </label>
							<span id="contact"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Complain Date: </label>
							<span id="complain_date"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Date of incident: </label>
							<span id="date_of_incident" ></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Date of incident: </label>
							<span id="address"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Details: </label>
							<span id="details"></span>
						</div>
					</div>
                    <div class="form-group" id="menu_details">
						<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
							<label>Withness Details: </label>
							<span id="withness_details"></span>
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
			<?php echo form_open('/admininistration/delete_announcement' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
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
        $('#cid').html(data.cid);
        $('#name').html(data.name);
        $('#contact').html(data.contact);
        $('#email').html(data.email);
        $('#subject').html(data.subject);
        $('#complain_date').html(data.complain_date);
 		$('#date_of_incident').html(data.date_of_incident);
 		$('#address').html(data.address);
 		$('#details').html(data.details);
		$('#withness_details').html(data.withness_details);
		$('#adddesignationid').modal('show');
 	}
	function delete_records(id,name){
		$('#delete_record_id').val(id);
		$('#person_name').html(name);
		$('#deleterecordid').modal('show');
	}
  
</script>
  	
