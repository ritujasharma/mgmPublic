<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$RgNo=$_REQUEST['RgNo'];
$uniq_id=$_REQUEST['uniq_id'];
$FormNo=$_REQUEST['FormNo'];
$AdmCancId=base64_decode($_REQUEST['B']);
$C=base64_decode($_REQUEST['C']);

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
    function UploadFile(){
    $.ajax({
        url: "AdmsnCancelReqSave.php?spcl_value=SaveFile",
        type: "POST",
        data:  new FormData(AdmsnForm),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg2").html(response);
			$(".body_overlay").hide();
            //ajax_combo3("ExamFormPaymentSave.php","#ExamFormPayment","#SaveMsg","",".body_overlay","SaveExamFormPayment");
		}	        
    });
}

</script>


<script type="text/javascript">
	
// Load the Google Transliterate API
google.load("elements", "1", {
    packages: "transliteration"
});

function onLoad() {
var options = {
    sourceLanguage:
        google.elements.transliteration.LanguageCode.ENGLISH,
    destinationLanguage:
        [google.elements.transliteration.LanguageCode.MARATHI],
    shortcutKey: 'ctrl+g',
    transliterationEnabled: true
};
// Create an instance on TransliterationControl with the required options.
var control = new google.elements.transliteration.TransliterationControl(options);
// Enable transliteration in the textbox with id 'transliterateTextarea'.
control.makeTransliteratable(['FullNameM']);
}
google.setOnLoadCallback(onLoad);
</script>
</head>
<body>
<?
    $SqlIcrStud="select * from icrregnforms where uniq_id in(select AdmCancUniqId from AdmCancRequest where AdmCancId='$AdmCancId')";
    $ResIcrStud=fexecute($SqlIcrStud);
    $GetResultStud=farray_fetch($ResIcrStud);
    extract($GetResultStud) ;
    $CandidateName=$Name." ".$Father." ".$CfLastName;
    $CandidateNameM=$CfFnameMar." ".$CfMnameMar." ".$CfLnameMar;
    $BirthDate = date("d-m-Y", strtotime($BirthDate));
    $MaritalStat=get_val("select CdDesc from codes where CdType='RL' and CdId='$Marital'","CdDesc");
    $FacName=get_val("select FcDesc from Faculty where CfFacId='$CfFcId'","FcDesc");
    $CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
    $BranchName=get_val("select branch_name from branch where branch_code='$Branch' and CfCoId='$CfCoId'","branch_name");
    $CfBrId=get_val("select CfBrId from branch where branch_code='$Branch' and CfCoId='$CfCoId'","CfBrId");
    $EmName=GetEmName($EmId);
    $ClgName=get_val("select CgName from Colleges where CgId='$CgId'","CgName");

    $SqlAdmCancRequest="select * from AdmCancRequest where AdmCancRgNo='$RgNo' and AdmCancUniqId='$uniq_id' and AdmCancStat='1'";
    $ResSql=fexecute($SqlAdmCancRequest);
    $GetResult=farray_fetch($ResSql);
    extract($GetResult);

    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
   $CtWrkFlwId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwRole='$UsrRoleAutoId' and WrkFlwId='5' limit 1","WrkFlwPId");
    $Abc= $CtWrkFlwId+1;
    
    $Mode="Add";
    if($AdmCancFile!="")
    {
        $Mode="View";
    }


    if($_SESSION['CgId']!="") //if clg login
    {
        if($EntryStat=='E' or $EntryStat==$Abc)
        {
            $DisableApp="disabled";
            $DisableRjct="disabled";
            $DisableRmk="disabled";
        }
        elseif($AdmCancRmk=='')
        {
            $DisableApp="enabled";
            $DisableRjct="disabled";
        }
        elseif($AdmCancRmk!='')
        {
            $DisableApp="disabled";
            $DisableRjct="enabled";
        }
    }
    else
    {
        if($EntryStat=='E' )
        {
            $DisableApp="disabled";
            $DisableRjct="disabled";
            $DisableRmk="disabled";
        }
        elseif($AdmCancRmk=='')
        {
            $DisableApp="enabled";
            $DisableRjct="disabled";
        }
        elseif($AdmCancRmk!='')
        {
            $DisableApp="disabled";
            $DisableRjct="enabled";
        }
    }


?>
<form method="post" name="AdmsnForm" id="AdmsnForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Cancel</strong></div>
        <div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="form-group col-md-3">
                <label>Full Name</label> 
                <input type="text" class="form-control input-sm" value="<?echo $CandidateName;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>पूर्ण नाव</label>
                <input type="text" class="form-control input-sm" name="FullNameM" id="FullNameM" value="<?echo $CandidateNameM;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Date of Birth</label>
                <input type="text" class="form-control input-sm" name="BirthDate" id="BirthDate" value="<?echo $BirthDate;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Mobile</label>
                <input type="text" class="form-control input-sm" name="Mobile" id="Mobile" value="<?echo $Mobile;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Email</label>
                <input type="text" class="form-control input-sm" name="EMail" id="EMail" value="<?echo $EMail;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Marital Status</label>
                <input type="text" class="form-control input-sm" name="Marital" id="Marital" value="<?echo $MaritalStat;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Age</label>
                <input type="text" class="form-control input-sm" name="StuAge" id="StuAge" value="<?echo $StuAge;?>" readonly/>
            </div>

            <div class="form-group col-md-3">
                <label>Faculty</label>
                <input type="text" class="form-control input-sm" name="Faculty" id="Faculty" value="<?echo $FacName;?>" readonly/>
            </div>
            <div class="form-group col-md-3">
                <label>Course</label>
                <input type="text" class="form-control input-sm" name="CfCoId" id="CfCoId" value="<?echo $CourseName;?>" readonly/>
            </div>

            <div class="form-group col-md-2">
                <label>Branch</label>
                <input type="text" class="form-control input-sm" name="Branch" id="Branch" value="<?echo $BranchName;?>" readonly/>
            </div>

            <div class="form-group col-md-2">
                <label>Exam</label>
                <input type="text" class="form-control input-sm" name="EmName" id="EmName" value="<?echo $EmName;?>" readonly/>
            </div> 
            <div class="form-group col-md-5">
                <label>College</label>
                <input type="text" class="form-control input-sm" name="ClgName" id="ClgName" value="<?echo $ClgName;?>" readonly/>
            </div>
        </div>
            <div class="row">
                <div class="form-group col-md-5">
                    <label>Reason For Admission Cancellation <span style="color:red">*</span></label>
                    <input type="text" name="AdmCancReason" id="AdmCancReason" value="<?echo $AdmCancReason;?>" class="form-control input-sm"  required/>
                </div>
                <div class="form-group col-md-2">
                    <label>Remark</label>
                    <input type="text" name="AdmCancRmk" id="AdmCancRmk" value="<?echo $AdmCancRmk;?>" class="form-control input-sm" <?echo $DisableRmk; ?>/>
                </div>
                <div class="form-group col-md-2">
                    <?
                    if($Mode=="Add")
                    {
                        ?>
                        <label>Upload File <span style="color:red">*</span></label>
                        <input type="file" name="AdmCancFile" id="AdmCancFile" class="form-control input-sm">
                        <?
                    }
                    elseif($Mode=="View")
                    {
                        
                        $FileName_Final="../uploads/".$uniq_id."/".$AdmCancFile; 
                        ?><!-- <a href="<?echo $FileName_Final;?>" style="color:green;" target="_blank">View File</a> -->
                        <div style="margin-top:25px;">
                        <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Admission Cancellation Document / Letter ";?>" data-id="<? echo $FileName_Final; ?>" title="View Challan Photo" style="width:100%;">View Document</button>
                        </div>
                        <?
                    }
                    ?>
                    
                </div>

                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                    <input class="btn btn-primary btn-sm" type="button" name="Apprv_Req" id="Apprv_Req" value="Approve"  onclick='return ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnForm","#SaveMsg2","",".body_overlay","ApproveReq");' style="width:100%;"   <? echo $DisableApp; ?> />
                    </div>
                </div>

                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                    <input class="btn btn-danger btn-sm" type="button" name="Reject_Req" id="Reject_Req" value="Reject"  onclick='return ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnForm","#SaveMsg2","",".body_overlay","RejectReq","<? echo $AdmCancId; ?>");' style="width:100%;" <? echo $DisableRjct;?> />
                    </div>
                </div>
                    
                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                       <!--  <input class="btn btn-danger btn-sm" type="button" name="BtnBack" id="BtnBack" value="Back" onclick='return BackButton();' style="width:100%;"/> -->
                        <a href="AdmsnCancelApprvl.php?sel_session=<?echo $BatchNo;?>&sel_faculty=<?echo $CfFcId;?>&C=<?echo base64_encode($C);?>" class="btn btn-danger btn-sm" style="width:100%;">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="uniq_id" name="uniq_id" value="<?echo $uniq_id;?>">
    <input type="hidden" id="FormNo" name="FormNo" value="<?echo $FormNo;?>">
    <input type="hidden" id="RgNo" name="RgNo" value="<?echo $RgNo;?>">
    <input type="hidden" id="BatchNo" name="BatchNo" value="<?echo $BatchNo;?>">
    <input type="hidden" id="EmId" name="EmId" value="<?echo $EmId;?>">
    <input type="hidden" id="sel_college" name="sel_college" value="<?echo $CgId;?>">
    <input type="hidden" id="sel_faculty" name="sel_faculty" value="<?echo $CfFcId;?>">
    <input type="hidden" id="sel_course" name="sel_course" value="<?echo $CfCoId;?>">
    <input type="hidden" id="sel_branch" name="sel_branch" value="<?echo $CfBrId;?>">
    <input type="hidden" id="ApproveStat" name="ApproveStat" value="<?echo $C;?>">

    <div id="SaveMsg2"></div>
</div>
<div id="myModal" class="modal fade" role="dialog" style="padding:0px;">
    <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><p id="pTest" style="margin-bottom:0px;"></p></h4>
            </div>
            <div class="modal-body">
                <embed scr="" id='show' frameborder="0" width="100%" height="100%"/>
            </div>
        </div>
    </div>
</div>

<script>
    function BackButton()
    {
        document.AdmsnForm.action = "<?echo $BackBtnUrl="AdmsnCancelApprvl.php?sel_session=$BatchNo&sel_faculty=$sel_faculty&D=$D";?>";
        document.AdmsnForm.submit();
    }
	
$( "#AdmCancRmk" ).keyup(function() {
$("#Reject_Req").prop("disabled", !this.value);
$("#Apprv_Req").prop("disabled", this.value);
});
</script>

</form>
<script>
$(document).on("click", ".open-AddBookDialog", function () {
	var path = $(this).data('id');
	var docname = $(this).data('prod-id');
	jQuery('embed#show').attr('src', path);
	$('p#pTest').text(docname)
});

</script>
</body>
</html>