<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center">Sr No.</th>
            <th width="15%">Exam Name</th>
            <th width="10%">Exam Short Name</th>
            <th width="20%">Course Name</th>
            <th width="10%" style="text-align:center">Total Marks</th>
            <th width="10%" style="text-align:center">CAP Rounds</th>
            <th width="10%" style="text-align:center">Minimum Preference</th>
            <th width="10%" style="text-align:center">Maximum Preference</th>
            <th width="10%" style="text-align:center">Threshold Preference</th>
            <th width="10%" style="text-align:center"> Action</th>
        </tr>
    </thead>
    
    <tbody id="myTableBody">
        <?
            if(!empty($sel_course)){ $condi="where SnNo='$sel_session' and FacId='$sel_faculty' and CfCoId='$sel_course' and EntryStat='1'";}
            if (!empty($sel_branch)) 
            {
               $cond2=" and CfBrId='$sel_branch' and EntryStat='1'";
            }
            if ($_REQUEST['spcl_value']=='EditExam') 
            {
            	$sql="select * from ".TABLE_EntranceExm." where EntryStat='1' order by EntId desc";
            }else{
              $sql="select * from ".TABLE_EntranceExm ."  $condi $cond2 order by EntId desc";
            }
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data); 
                $CoName=get_val("select concat(CoCode,'-',CoName) as CoName from ".TABLE_COURSES." where CfCoId='$CfCoId' limit 1","CoName");?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EntName;?></td>
                    <td><?echo $EntShName;?></td>
                    <td><?echo $CoName;?></td>
                    <td style="text-align:center"><?echo $EntTotMarks;?></td>
                    <td style="text-align:center"><?echo $EntCapRounds;?></td>
                    <td style="text-align:center"><?echo $EntMinPref;?></td>
                    <td style="text-align:center"><?echo $EntMaxPref;?></td>
                    <td style="text-align:center"><?echo $EntThresholdPref;?></td>
                    <td align="center">
					<a href="#" onclick='return ajax_combo3("EntranceExmSave.php","#EntrExmMaster","#LisEntranceExm","",".body_overlay","EditExam","<? echo $EntId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;margin-left: -14px;"></i></a>
					<? echo " <b>|</b> ";?>
                    <a href="#" onclick="return del_sess(<?echo $EntId; ?>);"><i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a>
                   </td>
                </tr><?
            }
            if($count==0)
            {?>
                <tr>
                    <td style="text-align:center;color:red" colspan="9">No Records Found...!</td>
                </tr> <?
            }?>
    </tbody>
</table>