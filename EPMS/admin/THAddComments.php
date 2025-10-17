<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$sid=base64_decode($_GET['A']);
$TId= $_SESSION['TeacherId'];
$TechType=get_val("select TechType from ".TABLE_TPROFILE." where TeacherId='$TId'  ","TechType");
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
<form name="AddComment" id="AddComment" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<?include("ThStudComDetailView.php");
                        if($TechType=="I"){$ReportType='35';}if($TechType=="E"){$ReportType='36';}
						if(SESSION_CALENDAR=="True")
                        {
                            $sql="select ExmId,SnSrNo,EmId from CtAdmsnForm   where AfId='$AfId'  ";
                            $res=fexecute($sql);
                            $count=0;
                            while($data=farray_fetch($res))
                            {
                                extract($data);
                            }
                             $SnDtType=DataEntryStat($ExmId, $EmId, $ReportType, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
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
                        <div class="col-md-3" style="padding-top:6px; padding-bottom:6px;">
							<label>Document Type<span style="color:red">*</span></label>
							<? $SqlDoc="SELECT `DocId`, `DocName` FROM ".TABLE_DOCUMENT." WHERE DocTypCode='TH' and  DocId!='35' and  EntryStat='1' ";
							sel_property("sel_doc",$SqlDoc,"DocId","DocName",$sel_doc,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("THAddCommentSave.php","#AddComment","#StuStatus","",".body_overlay","Div_response")');?>
					   </div>
                       <div class="form-group col-md-3" style="padding-top:6px; padding-bottom:6px;" >
                           <label>Comments/Remarks<span style="color:red">*</span></label>
							<textarea id="Comments" name="Comments" rows="4" cols="50" class="form-control input-sm" <?echo $disabled;?> ></textarea>
                        </div>
                        <div class="col-md-6"  style="padding-top:6px; padding-bottom:6px;">
						<label>Documents Detail:</label>
						<table id="StudDocDetailsTbl" width="100%" align="center">
							<thead>
								<tr>
									<th width="10%" style="text-align:center">Sr No.</th>
									<th width="30%">Documents Name</th>
									<th width="30%">Documents Description</th>
									<th width="20%" style="text-align:center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?
								$Uname=get_val("SELECT 	uname FROM " . TABLE_LOGIN . " WHERE `login_id` = '$login_id' limit 1","uname");
								//$FileNameFinal="../uploads/Thesis".$StuId."/";
                                $FileNameFinal="../uploads/Thesis/".$sid."/";
								$SqlDocMaster="SELECT * from " . TABLE_DOCUPLOAD . " where  EntryStat='1' and StuId='$sid' order by Id ";
								$ResSqlDocMaster=fexecute($SqlDocMaster);
								while($DataDocMaster =farray_fetch($ResSqlDocMaster))
								{
									extract($DataDocMaster);
									
									$Did[]=$StuFileDocId;
									$FileName[]=$StuFileName;
									
								}
								foreach($Did as $key =>  $DocId)
								{
									$SqlTabStuDocument="select * from ".TABLE_DOCUMENT." where DocId='$DocId' and EntryStat='1' ORDER BY `DocOrder`";
									$ResTabStuDocument=fexecute($SqlTabStuDocument);
									$DataTabStuDocument=farray_fetch($ResTabStuDocument);
									extract($DataTabStuDocument);
									$Id=$DocId;
									$docName[]=$DocName;
									$StuFileDesc=get_val("select StuFileDesc from ".TABLE_DOCUPLOAD." where StuId='$sid' and StuFileDocId='$Id'","StuFileDesc");
									?>
									<tr>
										 <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
										 <td class="text-left"><? echo $docName[$key]; ?></td>
										 <td class="text-left"><? echo $StuFileDesc; ?></td>
										 <td class="text-center">
											<a  href="<?echo $FileNameFinal.$FileName[$key];?>" style="background-color:<? echo $style_btn_color;?>"   name="view_lc_cert" target="_blank">View Document</a>
										</td>
								 </tr>
								<?}
								
								?>
							</tbody>
							</table>
						</div>
						
					</div>
					<br>
					<div class="row"  style="padding-bottom:6px;">
						<div class="col-md-1" <?echo $style;?>>
                            <input style="margin-top:22px;width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn  btn-sm" <? echo $disabled;?> onclick="SaveDocument11()" />		
                        </div>
                        <div class="col-md-1" style="padding-top:10px;">
                            <!-- <a href="THEvalStudDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a> -->
                            <a href="THEvalStudDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
                        <div class="col-md-3" style="color: red;font-size: 18px;margin-top: 33px;">
							<? echo $msg; ?><br>
						</div>
					</div>
                    <br>
                    <div class="col-md-12" style="padding-left:0;">
                        <table id="StudDocDetailsTbl" align="center" width="100%" style="padding-top:50px;">
                            <thead>
                                <tr>
                                    <th  style="text-align:center" width="10%">Sr No.</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Documents Name</th>
                                    <th width="70%">Remarks</th>
                                    <th style="text-align:left" width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?
                            $mob=substr($Uname,"1");
                            $TId= $_SESSION['TeacherId'];
                            $SqlStatus="select * from ".TABLE_THESIS_RESULTS." where TeacherId='$TId' and ThesisId='$StuId' and  WorkFlowId IN ('0','4')";
                            $ResSqlStatus=fexecute($SqlStatus);
                            while($DataSqlStatus =farray_fetch($ResSqlStatus))
                            {
                                extract($DataSqlStatus);
                                $Id=$Id;
                                ?>
                                    <tr>
                                            <td style="text-align:center; vertical-align:middle;" width="10%"><? echo ++$cnt; ?></td>
                                            <td class="text-left" width="10%">
                                            <? 
                                            $changeDate = date("d-m-Y", strtotime($EntryTime));
                                            echo $changeDate; ?>
                                            </td>
                                            
                                            <td class="text-left" width="10%">
                                            <?
                                            $DocName=get_val("select DocName from ".TABLE_DOCUMENT." where DocId='$DocId' limit 1","DocName");
                                            echo $DocName; ?>
                                        </td>
                                        <td class="text-left" width="60%">
                                            <? echo $Comments; ?>
                                        </td>
                                            
                                            <td class="text-left" width="10%">
                                            <a href="#"class="open-AddBookDialog  view_data" id="<?php echo $Id; ?>" >View</a>
                                        </td>
                                            
                                        <input type="hidden" name="TeacherId[]" value="<?echo $TeacherId;?>" >
                            
                                    </tr>
                            <?}?>
                        </table>
                        <div id="dataModal" class="modal fade container"  style="margin-left: -16%!important;">  
                            <div class="modal-dialog col-md-12" style="width:50%!important;"> 
                                <div class="modal-content">  
                                    <div class="modal-header">  
                                        <button type="button" style="background:#9a626200;"class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title" align="center" style="font-size:20"><b>Thesis Remarks/Comments Details</b></h4> 
                                    </div>  
                                    <div class="modal-body" id="document_detail" style="display: inline-block!important;width:100%!important;height: 300px!important"></div>  
                                    <div class="modal-footer">  
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>  
                                    </div>  
                                </div>  
                            </div>  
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
