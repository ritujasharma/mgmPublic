<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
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
jQuery(document).ready(function($){
   
      $('.add option:first').after($('<option />', { "value": 'N', text: 'Add New' }));
});

function FuncDelete(Id)
{
    var del=confirm("Are you sure you want to delete?");
        if (del==true)
        {
            ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","Delete",Id)
        }
        else
        {
            exit();
        }
}
function ToPdf()
{
    //document.getElementById("AdmElg").target = "_blank";
    document.AdmElg.action = "ElgibilityPdf.php";
    document.AdmElg.submit();
}
function checkthis(ChkBoxId,Para1,Para2)
{
	var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true)
    {
		$("."+Para1).prop("readonly",false);
		$("."+Para1).prop("checked",false);
		$("."+Para1).css("background","");
		$("."+Para1).css("pointer-events","");
	}else
    {
        $("."+Para1).prop("checked",false);
		$("."+Para1).css("background","transparent");
		$("."+Para1).css("pointer-events","none");
		$("."+Para1).prop("readonly",true);
	}
}
$(function(){
    $("#PdfDiv").hide();
});
</script>
</head>
<body>
<form method="post" name="AdmElg" id="AdmElg" autocomplete="off" class="form-group" target="_blank" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Qualification Configuration Master </strong>
                    </div>
                    <div class="form-group col-md-2" id="PdfDiv" style="margin-bottom: 0px;" >
                        <a href="#" onclick="return ToPdf();"><i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 20px;color: red;float: right;"></i></a>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","Session");','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#TdCourse","",".body_overlay","Faculty")',$label,$name,$value,'1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#TdBranch","",".body_overlay","Course")',$label,$name,$value,'1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QualiConfigSave.php","#AdmElg","#TdExam","",".body_overlay","Branch")',$label,'1',$IsLabel,$name); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam('1','1',$size,'form-control input-sm',$disabled,$condition,'ajax_combo3("QualiConfigSave.php","#AdmElg","#Res","",".body_overlay","CheckSrnNo")','Exam Sr No.','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');?>
                    </div>
                    
                </div>
            </div>
           
        </div>
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Qualification Configuration Master </strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" >
                        <label>Qualification Group</labeL><span style="color:red">*</span>
                        <select multiple  class="form-control input-sm " name="Group[]" id="Group" >
                            <?
                            
                                foreach(range('A','Z') as $v)
                                {
                                    ?><option value="<? echo $v;?>" > <? echo "Group - ". $v;?> </option><? 
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-2"  id="DivAdmTyp">
                       <? SelectCodes($condition,$refresh,"form-control input-sm multiselect ","ElgCoAdmMode",$onclick,'1','Admission Mode','ADM_TYPE',$disabled,'1');
                       ?>
                    </div>
                    <div class="form-group col-md-2" id="QualCo">
                       <? Select_Course_Elg(" and ElgCoPId=ElgCoId ",'1',$required,$size,"form-control input-sm add",$disabled,'ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","ShowQuaLvl")',$label,'QualCourse',$QualCourse,'1');?>
                    </div>
                    <div class="form-group col-md-2" id="Lvl">
                        <?SelectCodes($condition,$refresh,"form-control input-sm","ElgCoType",$onclick,'1','Qualification Type','QUALI_TYP',$disabled,$multicheckbox)?>
                        <input type="hidden" name="HiddenElgCoType" id="HiddenElgCoType" >
                    </div>
                    <div class="form-group col-md-2" id="Lvl">
                        <?select_level($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label,'ElgCoLevel',$ElgCoLevel,$onclick,'1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql);?>
                        <input type="hidden" name="HiddenElgCoLevel" id="HiddenElgCoLevel" >
                    </div>
                     <div class="form-group col-md-2" >
                        <label>Course Code</labeL><span style="color:red">*</span>
                        <input type="text" class="form-control input-sm" name="ElgCoCode" id="ElgCoCode">
                    </div>
                    <div class="form-group col-md-2" >
                        <label>Course Short Name</labeL><span style="color:red">*</span>
                        <input type="text" class="form-control input-sm" name="ElgCoShName" id="ElgCoShName" >
                    </div>
                    <div class="form-group col-md-4" >
                        <label>Course Name</labeL><span style="color:red">*</span>
                        <input type="text" class="form-control input-sm" name="ElgCoName" id="ElgCoName" >
                    </div>
                   
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("QualiConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","SaveCoElg")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1 form-group">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-12" ><label> Must Enter Fields</label> </div>
                    <div class="form-group col-md-12" >
                        <?
                        $ArrMustFie=array('Pass Year','Registration Number','Seat Number','Obtained Marks','Total Marks','Percentage For Enter','Auto Calculate Percentage','Grade','Class','Place','Board / Degree Document',"College / School Name ","Home University Qualification
                        ","State General Merit Score","State General Merit Score (passed/permitted)","State General Merit Score from Maharashtra/All India","State General Merit No.");
                        $ArrMustFieVal=array('PassYear','RgNo','SeatNo','ObtMarks','TotMarks','EnterPerc','AutoPerc','Grade','Class','Place','Doc','SchOrClg','HomeUnivQual','StateGEN_MeritScore','SGMPassPer','SGMPassFrom','SGMNo');
                             
                        foreach($ArrMustFie as $KeyFie => $MustFie)
                        {
                            ?><div class="col-md-2">
                                <input type="hidden" name="ArrMustFie[]" value='<? echo $ArrMustFieVal[$KeyFie];?>'>
                                <input type="checkbox" name="CheckMustFields[]" id="<? echo $ArrMustFieVal[$KeyFie];?>" value='<? echo $ArrMustFieVal[$KeyFie];?>'> <? echo $MustFie;?>
                            </div><?
                        }

                       ?>
                       
                       <input type="hidden" name="HiddenMustFields" id="HiddenMustFields" >
                       <input type="hidden" name="HiddenElgCoMustJson" id="HiddenElgCoMustJson" >
                    </div>
                    
                </div>
                <div class="row" style="padding-top:15px;">
                    <div class="form-group col-md-12" ><label> Add Yearly / Semester Details</label> </div>
                    <div class="col-md-12 form-group">
                        <div class="col-md-2 form-group">
                            <label>No Of Years / Semester</label>
                            <input type="number" name="TxtForNoYrOrSem" id="TxtForNoYrOrSem" value='' class="form-control input -sm" onchange='ajax_combo3("QualiConfigSave.php","#AdmElg","#ShowTblView","",".body_overlay","ShowTblView")'>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>No Of Heads</label>
                            <input type="number" name="TxtForheads" id="TxtForheads" value=''class="form-control input -sm" onchange='ajax_combo3("QualiConfigSave.php","#AdmElg","#ShowTblView","",".body_overlay","ShowTblView")'>
                        </div>
                        <div class="col-md-12 form-group" id="ShowTblView"></div>
                    </div>
                   
                </div>
            </div>
         </div>
        <div id="Res" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
    </div><?
    $TblArray=array("CoursesElg");
    $InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
</form>

</body>
</html>