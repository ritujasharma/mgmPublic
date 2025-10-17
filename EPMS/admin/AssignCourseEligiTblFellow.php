<? extract($_POST);
$Url="AssignCourseEligiSaveFellow.php";
$FormID="#AssiElg";
$ListRecPhpName="AssignCourseEligiTblFellow.php";
if(empty($EligiFac)){$EligiFac=$sel_faculty;}
if(empty($EligiCou)){$EligiCou=$sel_course; }

?>
<div class="panel panel-default">
<div class="panel-body" style="background-color:#eeeeee;padding-top: 3px;">
<div class="row">
     <div class="col-md-2 form-group" id="DivFacultyS" >
         <label>Faculty</label>
        <?//$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourseS","",".body_overlay","EigiCourses");';
        $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#ListRecList","",".body_overlay","ListRecList");';
        $sql_faculty="select CfFacId, FcDesc from " . TABLE_FACULTY . " where CfFacId!='' $cond1 $condition";
        sel_property("EligiFac",$sql_faculty,"CfFacId","FcDesc", $EligiFac,"1",$required,$size,"form-control input-sm",$disabled,$onclick);?>
    </div>
    <div class="col-md-4 form-group" style="margin-top:25px;">
        <input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...">
    </div>
 
    <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="5%" style="text-align:center">Sr No.</th>
            <th width="10%">Course Code</th>
            <th width="60%">Course Name</th>
            <th width="15%" style="text-align:center">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="do_this('ChkId[]','toggle');" />
            </th>
        </tr>
    </thead>
    <tbody id="myTableBody">
        <?
        $SnSrNo=GetSnSrNo($sel_session);
      
        $ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' and EntryTyp='2' limit 1","ElgId");
         ?><input type="hidden" name="HiddenElgId[]" id="HiddenElgId[]" value="<? echo $ElgId; ?>"><?
        
        $sqlCourse="select CoId,BrId from CtElgCourseChild where ElgId='$ElgId'";
        $ResCourse=fexecute($sqlCourse);
        while($Cou=farray_fetch($ResCourse))
        {  $ArrCoId[]=$Cou['CoId']; $ArrBrId[]=$Cou['BrId'];}

        if($ActionTyp=='1'){ $lvlCond='2';}  if($ActionTyp=='2'){ $lvlCond='1';}
        $sqlval="select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and Level='$lvlCond'";
        $Resval=fexecute($sqlval);unset($ArrValCou);
        while($val=farray_fetch($Resval))
        {  
            $valElgId=$val['ElgId'];
            $sqlvalco="select CoId from CtElgCourseChild where ElgId='$valElgId'";
            $Resvalco=fexecute($sqlvalco);
            while($valco=farray_fetch($Resvalco))
            {
                $ArrValCou[]=$valco['CoId'];
            } 

        }
        
        $ImpoldeArrValCou='"'.implode('","',$ArrValCou ).'"';
        $sql="select CfCoId, CoName,CoCode from " . TABLE_COURSES . " where CfFcId='$EligiFac' and IsExamDept='1' and CfCoId not in ($ImpoldeArrValCou) and CfCoId not in ($sel_course)";
        
        $ressql=fexecute($sql);
        $m_cnt=0;
        while($rows=farray_fetch($ressql))
        {
           extract($rows);

           if($ActionTyp=='1')
           {?>
                <tr>
                    <td style="text-align:center"><? echo ++$m_cnt;?></td>
                    <td><? echo $CoCode;?></td>
                    <td><? echo $CoName;?></td>
                    <td style="text-align:center">
                        <input type="checkbox" name="ChkId[]" id="<?echo "111".$CfCoId;?>" value="<?php echo $CfCoId;?>" <? if(in_array($CfCoId,$ArrCoId)){?> checked <?}?> onclick="return checkthis(<?echo '111'.$CfCoId;?>, <?echo $CfCoId;?>);">
                    </td>
                </tr><?
            }
            if($ActionTyp=='2')
            {
                $sql_branch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId='$CfCoId' and CfCoId!=''";
                $res_branch=fexecute($sql_branch);
                while($branch=farray_fetch($res_branch))
                {
                   extract($branch);
                    $co_name=$CoName. ' ( ' .$branch_name. ' ) ';
                   ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$m_cnt;?></td>
                        <td><? echo $CoCode;?></td>
                        <td><? echo $co_name;?></td>
                        <td style="text-align:center">
                            <input type="checkbox" name="ChkId[]" id="<?echo "111".$CfBrId;?>" value="<?php echo $CfBrId;?>" <? if(in_array($CfBrId,$ArrBrId)){?> checked <?}?> onclick="return checkthis(<?echo '111'.$CfBrId;?>, <?echo $CfBrId;?>);">
                             <input type="hidden" name="HidCoId[]" value="<? echo $CfCoId;?>">
                        </td>
                    </tr><?

                }
            }?>

            <?

        }
        ?>
    </tbody>
</table>

</div>
</div>
</div>