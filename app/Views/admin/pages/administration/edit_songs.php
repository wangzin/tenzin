<section class="content-header">
  	<h1>
	    Home
	    <small>Website Settings >> Update Song Details</small>
  	</h1>
</section>
<section class="content">
  	<div class="box box-primary">
	    <div class="box-body">
			<?php echo form_open('/admininistration/update_songs' , array('class' => 'form-horizontal validatable','id'=>'addupdateunit', 'enctype' => 'multipart/form-data'));?>
                <div class="form-group">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Cagetory:
                        <select name="cateogry" id="cateogry" class="form-control">
							<option value="<?=$data['category']?>"> <?=$data['category']?> </option>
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
                        <input type="text" name="name" value="<?=$data['name']?>" id="name" class="form-control" onclick="remove_err('name')">
                        <span class="text-danger" id="name_err"></span>
                    </div>
				</div>
                <div class="form-group" id="menu_image">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <label>Description: </label>
                        <textarea class="form-control summernote" id="song" name="song"><?=$data['song']?></textarea>
                    </div>
                </div>
				<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Title: </label>
                        <input type="text" name="name1" value="<?=$data['name1']?>" id="name1" class="form-control" onclick="remove_err('name')">
                        <span class="text-danger" id="name1_err"></span>
                    </div>
				</div>
                <div class="form-group" id="menu_image">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <label>Description: </label>
                        <textarea class="form-control summernote" id="song1" name="song1"><?=$data['song1']?></textarea>
                    </div>
                </div>
				<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
						<label>Song Path: </label>
						<input type="text" name="songpath" id="songpath" value="<?=$data['songpath']?>"  class="form-control" onclick="remove_err('name')">
						<span class="text-danger" id="songpath_err"></span>
					</div>
				</div>
				<div class="modal-footer">
					<div class="row pull-right">
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<input type="hidden" name="action_type" id="action_type" value="edit">
							<input type="hidden" name="record_id" id="record_id" value="<?=$data['id']?>">
							<button class="btn btn-success" type="submit"> <i class="fa fa-edit"></i> Save</button>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</section>

<script type="text/javascript">
	function addmore(tableID){
        var table = document.getElementById(tableID);
		var rowCount = table.rows.length;
		var row = table.insertRow(rowCount);
		var colCount = table.rows[1].cells.length;
		for ( var i = 0; i < colCount; i++) {
			var newcell = row.insertCell(i);
			var text = table.rows[1].cells[i].innerHTML;
			if (text.indexOf("[0]") > 0) {
				text = text.replace("[0]", "[" + (rowCount - 1) + "]");
			}
			if (text.indexOf("0") > 0) {
				text = text.replace("0", "" + (rowCount - 1) + "");
			}
			if (text.indexOf("_0") > 0) {
				text = text.replaceAll("_0", "_" + (rowCount - 1));
			}
			newcell.innerHTML = text;
			text = text.substring(text.indexOf('id='),text.length);
			var elementId = text.substring(3,text.indexOf(" ")).replace(/\"/g,'');
			switch (newcell.childNodes[0].type){
				case "text":
					newcell.childNodes[0].value = "";
				break;
				case "number":
					newcell.childNodes[0].value = "";
				break;
				case "checkbox":
					newcell.childNodes[0].checked = false;
				break;
			}
		}
        $('#tbl_row_count').val(rowCount);
        $('#para_table_count').val(rowCount);
    }

    function remove(tableID){
        var table = document.getElementById(tableID);
		var rowCount = table.rows.length;
		if (rowCount > 2) {
			table.deleteRow(rowCount - 1);
            $('#tbl_row_count').val(rowCount);
            $('#para_table_count').val(rowCount);
		}
    }
</script>
  	
