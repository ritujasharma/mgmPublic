<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
?>

<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function UploadTcLc(Id){
   $.ajax({
	  
        url: "StudRemarksSave.php?spcl_value=SaveStuDetails&Id="+Id,
        type: "POST",
        data:  new FormData(StudRemarks),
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
</head>
<body onload="changeHashOnLoad();">
<form method="post" name="StudRemarks" id="StudRemarks" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <legend>Remarks</legend>
        <div id="StudentApplyThesisList" class="table_responsive">
            <table id="myTable" class="table table-hover">
                <thead>
                    <tr>
                        <th style="text-align:center">Sr No.</th>
                        <th>Name</th>
                        <th>Name Of Examination</th>
                        <th >Documents Name</th>
                        <th >Upload Documents</th>
                        <th >Exam</th>
                        <th style="text-align:center">Remarks</th>
                        <th style="text-align:center">Response</th>
                        <th style="text-align:center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                        $condi="and  WorkFlowId IN ('2','3','4','5') order by Id DESC";
                        $sql="SELECT * FROM ".TABLE_THESIS_RESULTS." WHERE RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and  EntryStat='1' $condi";
                        $res=fexecute($sql);
                        $count=0;
                        while($data=farray_fetch($res))
                        {
                            extract($data);
                            $EvalType=get_val("select EvalType from ".TABLE_THESIS_DETAILS." where ThesisId='$ThesisId' and TeacherId='$TeacherId'","EvalType");
					        if($EvalType==""){$EvalType='Researcher';}
                            if($Role_Id=='TH2' )
                            {
                                if($Stu_Comments=='' and $App_Stat=='Y'){$Stu_Comments="--";}
                                $txt="Approved";
                            }	 
                            elseif($Role_Id=='R5'){$txt="Submitted";}
                            $ExmId=get_val("select ExmId from  CtAdmsnForm where AfId='$AfId' and EmId='$EmId' limit 1","ExmId");
                            $ExmName=GetExmName($ExmId);
                            $EmName=GetMasterName(Exams,$EmId);
                            //Role_Id ="TH2"(Researcher validation)
                            if($Role_Id=="TH2" and $App_Stat=='Y'){$dis="disabled";}
                            elseif($Role_Id=="TH2" and $App_Stat=='N'){$dis="";}
                            
                            //Role_Id ="R2"(evalutor validation)
                            if($Role_Id=="R5" and $App_Stat=='Y' and  $DocId=='0' and $Stu_Comments==''){$dis="	";}
                            //elseif(($Role_Id=="R2" and $App_Stat=='Y' and  $DocId!='0' and $Stu_Comments=='') or ($Stu_Comments!='')){$dis="disabled";}
                            elseif(($Role_Id=="R5" and $App_Stat=='Y' and  $DocId!='0' and $Stu_Comments=='') ){$dis="disabled";}
                            
                            
                            ?>
                            <tr>
                                <td style="text-align:center"><?echo ++$count;?></td>
                                <td ><?echo $EvalType;?></td>
                                <td ><?echo $ExmName;?></td>
                                <td>
                                <?
                                    $DocId;
                                    $DocName=get_val("select DocName from ".TABLE_DOCUMENT." where DocId='$DocId' and EntryStat='1'","DocName");
                                    echo $DocName; ?>
                                </td>
                                <td >
                                    <label style="padding-top: 3px;padding-bottom: 3px;"><input type="file" name="doc_<?echo $Id;?>" id="doc_<?echo $Id;?>" class="required"  <?echo $dis;?>> <span> </span></label> 
                                </td>
                                <td><?echo $EmName;?></td>
                                <td style="text-align:center">
                                    <a href="#"class="open-AddBookDialog  view_data" id="<?php echo $Id; ?>" >View</a>
                                </td>
                                <?if(($Role_Id=="TH2" and $App_Stat=='Y') or ($Role_Id=="R5" and $Stu_Comments!=''))
                                {?>
                                    <td style="text-align:center"><? echo $Stu_Comments;?></td>
                                        
                                    <td style="text-align:center"><font style="color: green;"><? echo $txt;?></font></td>
                                <?}
                                if(($Role_Id=="TH2" and $App_Stat=='N') or ($Role_Id=="R5" and $Stu_Comments==''))
                                {?>
                                    <td style="text-align:center">
                                        <textarea  name="chk_remarks<?echo $Id?>" id="chk_remarks<?echo $Id?>" value="<? echo $Stu_Comments;?>" rows="2" cols="20" <?echo $disabled;?>><? echo $Stu_Comments;?></textarea>
                                    </td>
                                        <td style="text-align:center">
                                        <input style="width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Submit" class="btn  btn-sm" <?echo $disabled?> onclick='return UploadTcLc("<?echo $Id;?>");'  />
                                    </td>
                                <?}?>
                                
                                
                            </tr>
                            <?
                           
                        }
                        if($count==0)
                        {
                    ?>
                            <tr>
                                <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                            </tr>
                    <?
                        }
                    ?>
                </tbody>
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
        <div class="row">
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stu_home.php');">Back</button>
                </div>
            </div>
        </div>
        <div id="StuStatus">
	</div>
	<div id="DivResponse"></div>
	</div>
    </div>
</form>
</body>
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