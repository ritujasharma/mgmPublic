<?
require("../shared/shared_files.php");
$upload_path = "../uploads/CropSign/";				
if(!file_exists($upload_path))
{
	mkdir($upload_path,0777);
}				
						
$thumb_width = "150";						
$thumb_height = "80";	

?>
<style type="text/css">
	.crop_preview_box_sign{width: 150px!important;height:80px!important; border: 1px solid #b6b6b6!important;
    background-color: #f7f7f7!important; margin: 10px 0 0 0!important;}
    .Instruction-ul {padding: 5px!important;margin-top: 10px!important;}
	.Instruction-ul>li{list-style: decimal!important;background: none!important;}
	.Instruction-ul>li>p{font-size: 10px!important;}
</style>
<link rel="stylesheet" type="text/css" href="../css/cropimage.css" />
<link type="text/css" href="../css/imgareaselect-default.css" rel="stylesheet" />
<!-- <script type="text/javascript" src="../js/cropjs/jquery.min.js"></script>
<script type="text/javascript" src="../js/cropjs/jquery.form.js"></script> -->
<script type="text/javascript" src="../js/cropjs/jquery.imgareaselect.js"></script>

<script type="text/javascript" >

    function SaveSign()
    {
    	var ias = $('#thumbnail').imgAreaSelect({instance:true});
        if(ias){
            ias.cancelSelection();
            ias.remove();
        };
        $.ajax({
            url: "UploadSignSave.php?spcl_value=SaveSign&del_id=",
            type: "POST",
            data:  new FormData($('#uploadform')[0]),
            beforeSend: function() {
                ///$('.body_overlay').show();
                $("#viewimage").html('');
            	///$("#viewimage").html('<img src="../images/loading.gif" />');
            },
            contentType: false,
            processData:false,
            success: showResponse         
        });
    }

    function UploadCropSign()
    {
    	var x1 = $('#x1').val();
		var y1 = $('#y1').val();
		var x2 = $('#x2').val();
		var y2 = $('#y2').val();
		var w = $('#w').val();
		var h = $('#h').val();
		if(x1=="" || y1=="" || x2=="" || y2=="" || w=="" || h==""){
			alert("Please Make a Selection First");
			return false;
		}
		
        $.ajax({
            url: "UploadSignSave.php?spcl_value=UploadCropSign&del_id=",
            type: "POST",
            data:  new FormData($('#form_thumbnail')[0]),
            beforeSend: function() {
                ///$('.body_overlay').show();
                ///$("#viewimage").html('<img src="../images/loading.gif" />');
            },
            contentType: false,
            processData:false,
            success: function(response) {
                    $('#DivResponse1').html(response);
                    ///$('.body_overlay').hide();
                    ///$("#viewimage").html('');
                   /* $('div.imgareaselect-selection').detach();
				    $('div.imgareaselect-border1').detach();
				    $('div.imgareaselect-border2').detach();
				    $('div.imgareaselect-border3').detach();
				    $('div.imgareaselect-border4').detach();
				    $('div.imgareaselect-handle').detach();
				    $('div.imgareaselect-outer').detach();*/
				     var ias = $('#thumbnail').imgAreaSelect({instance:true});
		            if(ias){
		                ias.cancelSelection();
		                ias.remove();
		            }
                }         
        });
    }
    
    function showResponse(responseText, statusText, xhr, $form)
    {

	    if(responseText.indexOf('.')>0)
	    {
			$('#thumbviewimage').html('<img src="<?php echo $upload_path; ?>'+responseText+'"   style="position: relative;" alt="Thumbnail Preview" />');
	    	$('#viewimage').html('<img class="preview" alt="" src="<?php echo $upload_path; ?>'+responseText+'"   id="thumbnail" />');
	    	$('#filename').val(responseText); 
			$('#thumbnail').imgAreaSelect({  minWidth: 150, minHeight: 80, handles: true  , onSelectChange: preview });
		}
		else
		{
			$('#thumbviewimage').html(responseText);
	    	$('#viewimage').html(responseText);
		}
    }
    
</script>

<script type="text/javascript">
function preview(img, selection) { 
	var scaleX = <?php echo $thumb_width;?> / selection.width; 
	var scaleY = <?php echo $thumb_height;?> / selection.height; 

	$('#thumbviewimage > img').css({
		width: Math.round(scaleX * img.width) + 'px', 
		height: Math.round(scaleY * img.height) + 'px',
		marginLeft: '-' + Math.round(scaleX * selection.x1) + 'px', 
		marginTop: '-' + Math.round(scaleY * selection.y1) + 'px' 
	});
	
	var x1 = Math.round((img.naturalWidth/img.width)*selection.x1);
	var y1 = Math.round((img.naturalHeight/img.height)*selection.y1);
	var x2 = Math.round(x1+selection.width);
	var y2 = Math.round(y1+selection.height);
	
	$('#x1').val(x1);
	$('#y1').val(y1);
	$('#x2').val(x2);
	$('#y2').val(y2);	
	
	$('#w').val(Math.round((img.naturalWidth/img.width)*selection.width));
	$('#h').val(Math.round((img.naturalHeight/img.height)*selection.height));
	
} 
</script>

<div class="container">
	<div class="row">
		<div class="crop_box col-md-12">
			<form class="uploadform" id="uploadform" method="post" enctype="multipart/form-data" action='UploadSignSave.php' name="photo">	
				<div class="crop_set_upload">
					<div class="crop_upload_label">Upload files: </div>
					<div class="crop_select_image">
						<div class="file_browser">
							<input type="file" name="imagefile" id="imagefile" class="hide_broswe" />
						</div>
					</div>
					<div class="crop_select_image">
						<input type="button" value="Upload" class="upload_button" name="submitbtn" id="submitbtn" onclick="return SaveSign()"/>
					</div>
				</div>
			</form>		

			<div class="crop_set_preview">
				<div class="crop_preview_left col-md-6"> 
					<div class="crop_preview_box_big" id='viewimage'></div>
				</div>
				<div class="crop_preview_right col-md-6">
					Preview (150x80 px)
					<div class="row">
						<div class="crop_preview_box_sign  col-md-6" id='thumbviewimage' style="position:relative; overflow:hidden;"> </div>
						<div class="col-md-6">
							<ul class="Instruction-ul">
								<li><p>Click on “Select Image” button</p></li>
								<li><p>Find image and click on Open Button</p></li>
								<li><p>Click on “Upload Image” button</p></li>
								<li><p>Crop image and click on Submit button</p></li>
							</ul>
						</div>
					</div>
					
					<form name="thumbnail" id="form_thumbnail" action="#" method="post" style="margin-left: -20px;">
						<input type="hidden" name="x1" value="" id="x1" />
						<input type="hidden" name="y1" value="" id="y1" />
						<input type="hidden" name="x2" value="" id="x2" />
						<input type="hidden" name="y2" value="" id="y2" />
						<input type="hidden" name="w" value="" id="w" />
						<input type="hidden" name="h" value="" id="h" />
						<input type="hidden" name="wr" value="" id="wr" />
						
						<input type="hidden" name="filename" value="" id="filename" />
						<div id="Msg" style="color:green;"></div>
						<div class="crop_preview_submit">
							<input type="button" name="upload_thumbnail" value="Save Thumbnail" id="save_thumb" class="submit_button" onclick="return UploadCropSign()"/> 
						</div>
						<div id="DivResponse1"></div>
					</form>
				</div>
			</div>
		</div>
	</div>	
</div>
