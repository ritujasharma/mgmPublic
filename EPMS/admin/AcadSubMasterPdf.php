<?php
ob_start();
session_start();
require_once("../shared/shared_files.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
extract($_POST);
require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,15,10,10);
$mpdf->SetDisplayMode('fullpage');
$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId='$sel_faculty' limit 1","FcDesc"); if($FcDesc==""){$FcDesc="NA";}
$CoName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName"); if($CoName==""){$CoName="NA";}
$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$sel_level' limit 1","LevelDesc"); if($LevelDesc==""){$LevelDesc="NA";}
$DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$sel_dept' limit 1","DeptName"); if($DeptName==""){$DeptName="NA";}
$BrName=GetMasterName('branch',$sel_branch);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br>
    <h4 align="center">List Of Academic Subjects</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tr>
        <td style="font-size:12px !important;" align="left"><b>Faculty: </b>'.$FcDesc.'</td>
        <td style="font-size:12px !important;" align="left"><b>Course: </b>'.$CoName.'</td>
    </tr>
    <tr>
        <td style="font-size:12px !important;" align="left"><b>Branch: </b>'.$BrName.'</td>
        <td style="font-size:12px !important;" align="left"><b>Department: </b>'.$DeptName.'</td>
    </tr>
</table>
';
$footer = '
<table style="font-size:10px !important;" width="100%" border="0" style="border:0px;">
    <tr>
        <td style="font-size:10px !important;" align="left"><b>Page {PAGENO} of {nb}</b></td>
        <td style="font-size:10px !important;" align="right"><b>Print Date & Time: </b>'.$date.'</td>
    </tr>
</table>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}
.wrap table {
}
.mytable tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
	font-size:11px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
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
</style>
</head>
<body>
	<div class="container-fluid">
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="50%" style="text-align: left;">Subject Name</th>
            <th width="20%" style="text-align:center">Approved</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SFacId=get_val("select SFacId from Faculty where CfFacId='$sel_faculty' limit 1","SFacId");
        $condition="";
        if($sel_faculty!="")
        {
            $condition=" and CfFacId='$sel_faculty'";
            if($sel_course!="")
            {
                $condition=$condition." and CfCoId='$sel_course'";
                if($sel_level!="")
                {
                    $condition=$condition." and DeptLvl='$sel_level'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                elseif($sel_branch!="")
                {
                    $condition=$condition." and CfBrId='$sel_branch'";
                    if($sel_dept!="")
                    {
                        $condition=$condition." and DeptId='$sel_dept'";
                    }
                }
                if ($EmId!="") 
                {
                   $condition=$condition." and EmId='$EmId'";
                }
            }
        }
        $sql="select Id, EsName, IsAprov from CtAcadSub where IsActive='1' $condition and EntryStat='1'";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);
            $Status="Yes";
            if($IsAprov=="0"){
                $Status="No";
            }
            ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $EsName;?></td>
                <td style="text-align:center"><?echo $Status;?></td>
                
            </tr>
    <?
        }
        if($count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="3">No Records Found...!</td>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>
    </div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>