<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TeacherId= $_SESSION['TeacherId'];
$TId= $_SESSION['TId'];
$sid=base64_decode($_GET['A']);
$SqlStudentInfo="select EmId,AfId,RgNo,Topic from " . TABLE_THESIS . " where StuId='$sid'";
$ResSqlStudentInfo=fexecute($SqlStudentInfo);
$DataSqlStudentInfo=farray_fetch($ResSqlStudentInfo);
extract($DataSqlStudentInfo);
$SqlICR="select Name,Father,FormNo,CfSnSrNo from icrregnforms where RgNo='$RgNo'";
$ResICR=fexecute($SqlICR);
$DataICR=farray_fetch($ResICR);
extract($DataICR);
$SnName=GetSnName($CfSnSrNo);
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
                url: "THAddCommentSave.php?spcl_value=SaveStuDetails&del_id=0",
                type: "POST",
                data:  new FormData($('#AddComment')[0]),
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
<form name="AddRatings" id="AddRatings" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<?
                        if($TechType=="I"){$ReportType='35';}if($TechType=="E"){$ReportType='36';}
						if(SESSION_CALENDAR=="True")
                        {
                            $sql="select ExmId,SnSrNo,EfEmId from ExamForms   where EfId='$EfId'  and EfRollNo!='' and EfPayStat='E' ";
                            $res=fexecute($sql);
                            $count=0;
                            while($data=farray_fetch($res))
                            {
                                extract($data);
                            }
                             $SnDtType=DataEntryStat($ExmId, $EfEmId, $ReportType, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
                            if($SnDtType=="")
                            {
                                $style="style='padding-top:10px;display:none;'";
                                $msg="Session is Closed...!";
                            }
                            else
                            {
                                $style="style='padding-top:10px;'";
                            }
                        }
                        ?>
                      <div class="form-group col-md-10">
								<span style="color:black;font-size:15px;"><b>Dissertation Number:</b><?echo  " ".$SnName."-". $FormNo;?></span>
						</div>
						<div class="form-group col-md-10">
								<span style="color:black;font-size:15px;"><b>Dissertation Title:</b><?echo  "  ".$Topic;?></span>
						</div>
                        <div class="col-md-12"  style="padding-top:6px; padding-bottom:6px;">
						<label>Description: Evaluation Ratings</label>
                        <table id="StudDocDetailsTbl" width="100%" align="center">
							<thead>
								<tr>
									<th width="10%" style="text-align:center">Sr No.</th>
									<th width="20%">Description</th>
									<th  width="20%" style="text-align:center">P= Poor</th>
									<th  width="20%" style="text-align:center">A= Average</th>
									<th  width="20%" style="text-align:center">G= Good</th>
									<th  width="20%" style="text-align:center">E= Excellent</th>
									
								</tr>
							</thead>
							<tbody>
								<?
								$SqlRatings="select * from ".TABLE_NAMESPACE." where type='EvalRating' order by code";
								$ResSqlRatings=fexecute($SqlRatings);
								while($DataResSqlRatings=farray_fetch($ResSqlRatings))
								{
									extract($DataResSqlRatings);
								
									$EvalRating=get_val("select EvalRating from ".TABLE_THESIS_RATINGS." where RId='$code' and ThesisId='$sid' and TeacherId='$TeacherId' and RgNo='$RgNo' and AfId='$AfId' and EmId='$EmId'","EvalRating");
									$Comments=get_val("select Remarks from ".TABLE_THESIS_RATINGS." where RId='$code' and ThesisId='$sid' and TeacherId='$TeacherId'  and RgNo='$RgNo' and EfId='$EfId' and EmId='$EmId'","Remarks");
								?>
									<tr>
										 <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
										 <td class="text-left"><? echo $name;?></td>
										 <td class="text-center">
										 <input type="radio" name="radio_<?echo $code;?>" value="P" required <? if($EvalRating=="P"){?> checked <?}?> >
										 </td>
										 <td class="text-center">
										 <input type="radio" name="radio_<?echo $code;?>" value="A" required <? if($EvalRating=="A"){?> checked <?}?> >
										 </td>
										 <td class="text-center">
										 <input type="radio" name="radio_<?echo $code;?>" value="G" required <? if($EvalRating=="G"){?> checked <?}?> >
										 </td>
										 <td class="text-center">
										 <input type="radio" name="radio_<?echo $code;?>" value="E" required <? if($EvalRating=="E"){?> checked <?}?> >
										 </td>
										 <input type="hidden" name="ratting[]" value="<?echo $code;?>" >
								   </tr>
								 <?
								}
								?>
							</tbody>
							</table>
                            </div>
						<div class="form-group col-md-6" style="padding-top:6px; padding-bottom:6px;    padding-left: 5%;" >
                           <label>Remarks<span style="color:red">*</span></label>
							<textarea id="Comments" name="Comments" rows="4" cols="50" class="form-control input-sm" <?echo $disabled;?> ><?echo $Comments;?></textarea>
                        </div>
						
					</div>
					<div class="row" style="padding-bottom:6px;    padding-left: 4%;">
						<div class="col-md-1" style="padding-top:10px;">
								<input style="margin-top:22px;width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn  btn-sm" onclick='ajax_combo3("THAddRatingsSave.php","#AddRatings","#StuStatus","",".body_overlay","THSaveStuDetails");'  />		
						</div>
						<div class="col-md-1" style="padding-top:10px;">
								<!-- <a href="THEvalStudDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a> -->
								<a href="THEvalStudDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
						</div>
					</div>
					</div>	
			</div>
        </div>
    </div>
    <input type="hidden" name="StuId" value="<?echo $sid;?>"/>
    </div>
    <div id="StuStatus">
    </div>
</form>	
</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>
<script>
	$(document).on('click', '.view_data', function() 
	{
		var Id = $(this).attr("Id");

		if (Id != '') 
		{
			$.ajax({
			url: "ThesisComModal.php",
			method: "POST",
			data: {
			Id: Id
			},
			success: function(data) 
			{
				$('#document_detail').html(data);
				$('#dataModal').modal('show');
			}
			});
		}
	});
</script>
