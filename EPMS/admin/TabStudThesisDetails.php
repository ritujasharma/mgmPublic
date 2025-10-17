
<?
require_once("../shared/shared_files.php");
$AfId=base64_decode($_REQUEST['A']);
//validation of session calendar for documents//
$Pay_Stat=get_val("select Pay_Stat from  ".TABLE_THESIS." where `AfId`='$AfId' and App_Stat!=''","Pay_Stat");
$app_stat=get_val("select App_Stat from " . TABLE_THESIS . " where 	`AfId`='$AfId' limit 1","App_Stat");
$app=['Y','G','E'];
if(in_array($app_stat,$app) && $Pay_Stat=='1')
{
	//$disabled="disabled";
	$msg="Payment Done...!";
}
// if(SESSION_CALENDAR=="True")
// {
	
// 	$sql="select ExmId,SnSrNo,EfEmId from ExamForms   where AfId='$AfId'  and EfRollNo!='' and EfPayStat='E' ";
// 	$res=fexecute($sql);
// 	$count=0;
// 	while($data=farray_fetch($res))
// 	{
// 		extract($data);
// 	}
// 	$sel_doc='31';
// 	echo $SnDtType=DataEntryStat($ExmId, $EfEmId, $sel_doc, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
// 	if($SnDtType=="")
// 	{
// 		echo "<br>"."closed";
// 		if($Pay_Stat!='1')
// 		{
// 			?><script>
// 			$('#pid').html('Session is Closed...!');
// 			</script><?
// 		}
// 		if($Pay_Stat=='1')
// 		{
// 			?><script>
// 			$('#pid').html('Payment Done');
// 			</script><?
// 		}
		
// 	}
// 	else
// 	{
// 		$app_stat=get_val("select App_Stat from " . TABLE_THESIS . " where 	`Mobile`='$Uname'limit 1","App_Stat");
// 		$app=['Y','G','E'];
// 		if(!in_array($app_stat,$app) && $Pay_Stat!='1')
// 		{
// 			?><script>$("#Topic").prop("disabled",false);</script><?	
// 			?><script>$("#sel_dissertation").prop("disabled",false);</script><?	
// 			?><script>$("#BtnPersDetsSaveC").prop("disabled",false);</script><?	
// 		} 
// 	}
// }




?>
<div class="panel-group submitresume" id="PanelPersDets" >
    <div class="panel panel-default">
        <div class="panel-heading pull-left full_container mb10">
            <div class="row">
                <div class="col-md-10">
                    <h4 class="panel-title pull-left">
                        <a>Add Details</a> 
                    </h4>
                </div>

               
            </div>
        </div>
        <div id="collapseOne">
            <!-- <form class="form-horizontal applyform" id="StudPersDetailsF" name="StudPersDetailsF" method="post" enctype="multipart/form-data"> -->
                <!-- Panel Body Start -->
                <div class="panel-body">
                 	<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<div id="topivdiv" class="form-group col-md-12" <? echo $style;?>>
							<label>Topic<span style="color:red">*</span></label>
							<input type="text" name="Topic" id="Topic" class="form-control input-sm" <?echo $disabled;?>/>
						</div>
						
						<div class="col-md-12" >
							<?
							$EmId=get_val("select EmId from Examforms where  AfId='$AfId'","EfEmId");
							$CoCode=get_val("select CoCode from ".TABLE_ICRREGN." where EmId='$EmId' limit 1","CoCode");
							$CfLevelId=get_val("select CfLevelId from Courses where CoCode='$CoCode' limit 1","CfLevelId");
							if($CfLevelId=='6'){$condition=" where type='TypeOfThesis'";}else{$condition=" where type='TypeOfDiss'";}
							select_TypDiss("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TabStudThesisDetailsSave.php","#FormTabMenu","#td_teacher","",".body_overlay","Typediss")'); ?>
						</div>
					</div>
						
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<div id="savediv" class="col-md-2 col-sm-12" <? echo $style;?>>
							<input type="button" class="ApprovDisable btn  btn-sm BtnPersDetails" name="BtnPersDetsSaveC" id="BtnPersDetsSaveC" <?echo $disabled;?> onclick='ajax_combo3("TabStudThesisDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SavePersonalDetails","0");' value="Save & Continue" style="width:100%; margin-top:25px;background-color:grey !important;color:white !important" />
						</div>
						
						<div class="col-md-1">
							<a href="ApplyForThesis.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:24px; width:125%;" /></a>
						</div>

						<input type="hidden" name="AfId" value="<?echo $AfId;?>"/>
						<div id="show" class="col-md-4 " style="padding-top: 25px;">
							<p id="pid" style="color:red;font-size:20px;"> <?echo $msg;?></p>
						</div>
					</div> 

					<div id="DivResponse"></div>
				</div>
                <!-- Panel Body End -->
            <!-- </form> -->
        </div>
    </div>
<script type="text/javascript">
	ajax_combo3("TabStudThesisDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","chk");
</script>