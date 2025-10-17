
<?$AfId=base64_decode($_REQUEST['A']);
$Pay_Stat=get_val("select Pay_Stat from  ".TABLE_THESIS." where `AfId`='$AfId' and App_Stat!=''","Pay_Stat");
if( $Pay_Stat=='1')
{
  $disabled="disabled";
}
  else{$disabled="";
}
?>
<style type="text/css">
    #StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<script>
function UploadTcLc(){
   $.ajax({
        url: "TabThDocDetailsSave.php?spcl_value=SaveDocDetails",
        type: "POST",
        data:  new FormData(FormTabMenu),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#DivResponse").html(response);
			$(".body_overlay").hide();
		}	        
    });
}
</script>
<div class="panel-group submitresume" id="PanelPersDets" >
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <div class="row">
                <div class="col-md-10">
                    <h4 class="panel-title pull-left">
                        <a>Documents Details</a> 
                    </h4>
                </div>
			</div>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudPersDetailsF" name="StudPersDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
					<div class="row" style="padding-top:10px; padding-bottom:35px;">
						<div class="col-md-4 ">
                            <label style="padding-left:0;"  class="control-label" for="textinput" id="UploadDocs">Upload Documents</label><span style="color:red"> *</span>
							<label style="padding-top: 3px;padding-bottom: 3px;"><input type="file" name="doc" id="doc" class="required"  <?echo $disabled;?>> <span> </span></label> 
							<span style="margin-left:2%;margin-top:10px;" id="error">
						</div>
						
						<div class="col-md-4" >
							<label>Description<span style="color:red"> *</span></label>
							<input  type="text" name="StuFileDesc" id="StuFileDesc" class="form-control input-sm" <?echo $disabled;?>/>
						</div>
						
						<div class="col-md-4" >
								<label>Document Type<span style="color:red">*</span></label>
								
								
								<? $SqlDoc="SELECT `DocId`, `DocName` FROM ".TABLE_DOCUMENT." WHERE DocTypCode='TH' and  DocId!='35' and  EntryStat='1' ";
							sel_property("sel_doc",$SqlDoc,"DocId","DocName",$sel_doc,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("TabThDocDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","Div_response")');
							?>
					   </div>
					  </div>
					  <div class="row" >
					    <div id="savediv" class="col-md-2" style="display:none;">
					        <input type="button" class="ApprovDisable btn btn-primary btn-sm" name="BtnPersDetsSaveC" id="BtnPersDetsSaveC" <?echo $disabled ;?> onclick='return UploadTcLc();' value="Save & Continue" style="width:100%; margin-top:25px;background-color:grey !important;color:white !important" />
                        </div>
					</div>

                        <input type="hidden" name="AfId" value="<?echo $AfId;?>"/>
                        <div id="show" class="col-md-4 " style="padding-top: 25px;">
							<p id="pid" style="color:red;font-size:20px;"> <?echo $msg;?></p>
						</div>
					<!--<div class="col-md-12" id="Div_response" style="margin-top: -3%;">-->
						<?  include("TabThDocDetailsTbl.php");?>
					<!--</div>-->
                    
                </div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>

    <input type="hidden" name="sel_session" id="sel_session" value="<? echo $sel_session; ?>"/>
    <input type="hidden" name="StuId" id="StuId" />
   
    <input type="hidden" name="StuAdmMode" id="StuAdmMode" />
    <input type="hidden" name="NextTabPersDets" id="NextTabPersDets" value="<? echo $NextValue; ?>" />
</div>