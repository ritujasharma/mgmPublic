<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="wrap">
<?
$SqlSchmDet="select scheme_name, total_marks from scheme_master where scheme_id='$scheme_id' limit 1";
$ResSchmDet=fexecute($SqlSchmDet);
$RowSchmDet=farray_fetch($ResSchmDet);
extract($RowSchmDet);

$SqlSchmCmplt=get_val("SELECT sum(marks) as TotMarks FROM `scheme_definition` where scheme_id='$scheme_id' and parent_id='0' and or_with='0' limit 1","TotMarks");
?><script>$("#btn_save").prop( "disabled", false);</script><?
if($SqlSchmCmplt>=$total_marks and $or_with=='' and $que_level='1' and $parent_id=='')
{
    ?><script>$("#btn_save").prop( "disabled", true);</script><?
}

?>
<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
    <tr style="height:25px;"><td style="padding-left:5px" width="10%"><b><? echo "Q.No.";?></b></td><td style="align:center;padding-left:10px;" width="60%"><b><? echo "Scheme Name - ".$scheme_name; ?></b></td><td style="text-align:center;" width="10%"><? echo "<b>Attempt</b>"; ?></td><td width="20%" style="text-align:center;"><b><? echo $SqlSchmCmplt." / ".$total_marks." Marks";?></b></td></tr>
<?
$sql="select * from scheme_definition where parent_id='0' and scheme_id='$scheme_id'";
$res=fexecute($sql);
while($rows=farray_fetch($res))
{
    $id=$rows['id'];
    $que_display=$rows['que_display'];
    $que_desc=$rows['description'];
    $que_marks=$rows['marks'];
    $section_name=$rows['section_name'];
    $or_with=$rows['or_with'];
    $attempt_que=$rows['attempt_que'];
    $total_que=$rows['total_que'];
    $atmpt=$attempt_que."/".$total_que;
    if($total_que=='0'){$atmpt='-';}
    if($or_with!=0)
    {
    ?><tr><td style="padding-left:5px"></td><td style="padding-left:160px !important;"><font color='red'><b><i>OR</b></i></font></td><td style="padding-left:10px"></td><td style="padding-left:10px"></td></tr><?
    }
    ?><tr><td style="padding-left:5px"><? echo $que_display; ?></td><td style="padding-left:10px;" width="60%"><a onclick='ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","EditScheme","<? echo $id;?>");'><? echo $que_desc; ?><? if(!empty($section_name)){echo "<font color='green'> Section - ".$section_name."</font>"; }?></a></td><td style="text-align:center;" width="10%"><? echo $atmpt; ?></td><td style="text-align:center;" width="15%"><? echo $que_marks; ?></td></tr><?
    
    $sql_sub="select * from scheme_definition where parent_id='$id' and scheme_id='$scheme_id'";
    $res_sub=fexecute($sql_sub);
    while($rows_sub=farray_fetch($res_sub))
    {   
        $sid=$rows_sub['id'];
        $que_display=$rows_sub['que_display'];
        $que_desc=$rows_sub['description'];
        $que_marks=$rows_sub['marks'];
        $attempt_que=$rows_sub['attempt_que'];
        $total_que=$rows_sub['total_que'];
        $atmpt=$attempt_que."/".$total_que;
        if($total_que=='0'){$atmpt='-';}
        
        ?><tr><td style="padding-left:20px !important;"><? echo $que_display; ?></td><td style="padding-left:20px !important;"><a onclick='ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","EditScheme","<? echo $sid;?>");'><? echo $que_desc; ?></a></td><td style="text-align:center;"><? echo $atmpt; ?></td><td style="text-align:center;"><? echo $que_marks; ?></td></tr><?
        $end="END";
    }
}
?>
</table>
</div>
</div>