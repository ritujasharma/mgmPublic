<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$sid=base64_decode($_GET['A']);
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
$CgId=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");


// $chk=get_val("select count(*) as chkcnt from ".TABLE_GUIDE_DETAILS." where GuideNOCDocId !='' and ThesisId='$sid' and EntryStat='1'","chkcnt");
// if($chk=='1'){$disabled="disabled";}else{$disabled="";}
?>
<html>
<head>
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

	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
        function SaveDocument11()
        {
			 $.ajax({
                url: "THChangeAssGuideSave.php?spcl_value=SaveStuDetails&del_id=0",
                type: "POST",
                data:  new FormData($('#AssignGuide')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
					
                    $('#StuStatus').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }
</script>
</head>
<body onload="changeHashOnLoad();">

<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="AssignGuide" id="AssignGuide" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<?include("ThStudComDetailView.php");
						?>

						<div class="form-group col-md-10">
							<? 
							$chk=get_val("select count(*) as chkcnt from ".TABLE_GUIDE_DETAILS." where App_Stat!='Y' and ThesisId='$sid' and EntryStat='1'","chkcnt");
                            if($chk==1 )
							{
                                $label="Previous Guide:";
                                $TeacherIds=get_val("select TeacherId from ".TABLE_GUIDE_DETAILS." where  App_Stat!='Y' and ThesisId='$sid' and EntryStat='1' limit 1","TeacherId");
                                $TeacherName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherIds' limit 1","FullName");
                            }
						
							$chk1=get_val("select count(*) as chkcnt from ".TABLE_GUIDE_DETAILS." where App_Stat='Y' and ThesisId='$sid' and EntryStat='1'","chkcnt");
                            if($chk1==1 and ($app_stat=="G" or $app_stat=="E"))
							{ 
                                $label="Guide:";
                                $TeacherId=get_val("select TeacherId from ".TABLE_GUIDE_DETAILS." where  App_Stat='Y' and ThesisId='$sid' and EntryStat='1' limit 1","TeacherId");
                                $TeacherName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherId' limit 1","FullName");
                            }?>
							<span style="color:black;font-size:15px;"><b><?echo $label;?></b><?echo  "  ".$TeacherName;?></span>
						</div>
					</div>
							
							<br>
					<div class="row" style="padding-top:10px; padding-bottom:10px;">
						<div class="col-md-4 ">
                        <label style="padding-left:0;"  class="control-label" for="textinput" id="UploadDocs">Upload Change Guide NOC Documents</label><span style="color:red"> *</span>
                        <label style="padding-top: 3px;padding-bottom: 3px;"><input type="file" name="doc" id="doc"    <?echo $disabled;?>> <span> </span></label> 
                        <span style="margin-left:2%;margin-top:10px;" id="error">
                        </div>
                    
                        <div class="col-md-3" style="margin-left:-10px;">
                            <label>Guide<span style="color:red">*</span></label>
                            <br>
                            <? 
                            $condi="select TId,FullName  from ".TABLE_TPROFILE." where CgId='$CgId' and TechType='G' and TeacherId NOT IN (select TeacherId from ".TABLE_GUIDE_DETAILS." where ThesisId='$sid' and App_Stat='N')";
                            $SqlStatus=$condi;
                                
                            $app_stat=get_val("select App_Stat from ".TABLE_TPROFILE." where CgId='$CgId' limit 1","App_Stat");
                            //$disabled="disabled";
                            sel_property("sel_guide",$SqlStatus,"TId","FullName",$sel_guide,'0','0','',"form-control input-sm",$disabled);
                            ?>
                        </div>
							<?if($App_Stat!='Y'){?>
								<div class="col-md-1" >
									<input style="margin-top:22px;width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn  btn-sm" <? echo $disabled;?> onclick="SaveDocument11()" />		
								</div>
							<?}?>
								<div class="col-md-1" >
									<!-- <a href="THChangeGuide.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a> -->
									<a href="THChangeGuide.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
								</div>
					</div>	
							 
					</div>
                </div>
            </div>
			<input type="hidden" name="StuId" value="<?echo $sid;?>"/>
        
        </div>
		</form>
		<div id="StuStatus">
		</div>
		
</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>
