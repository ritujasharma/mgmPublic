<div class="col-md-12">
    <div class="col-md-8 col-md-offset-2 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">Sr No.</th>
                    <!-- <?
                    //if (PARAM_CONFIG_MODE!="SRTMU") 
                    {   
                    ?>
                    <th width="30%">Super Faculty</th>
                    <? }?> -->
                    <th width="10%">Code</th>
                    <th width="30%">Name</th>
                    <th width="20%" style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
                $condition="where EntryStat='1'";
				//echo $sel_sup_fact;
                if($sel_sup_fact!="")
                {
                    $condition="where SFacId='$sel_sup_fact' and EntryStat='1'";
                }
                $sql_Faculty="select * from ". TABLE_FACULTY ." $condition "; 
                $res_Faculty=fexecute($sql_Faculty);
                $count=0;
                while($data_Faculty=farray_fetch($res_Faculty))
                {
                    $CfFacId=$data_Faculty['CfFacId'];
                    $FcCode=$data_Faculty['FcCode'];
                    $FcDesc=$data_Faculty['FcDesc'];
                    $SFacId=$data_Faculty['SFacId'];
                    $SFac=get_val("select concat(SFacCode,' - ',SFacName) as Name from CtSuperFaculty where SFacId='$SFacId' limit 1","Name");
                   /* echo "select concat(SFacCode,' - ',SFacName) as Name from CtSuperFaculty where SFacId='$SFacId' limit 1";*/

            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <!-- <?
                        //if (PARAM_CONFIG_MODE!="SRTMU") 
                        {   
                        ?>
                        <td><?echo $SFac;?></td>
                        <? }?> -->
                        <td><?echo $FcCode;?></td>
                        <td><?echo $FcDesc;?></td>
                        <td style="text-align:center">
                            <a href="#" onclick="FacultyEdit(<?echo $CfFacId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                            <? echo " <b>|</b> ";?>
                            <a href="#" onclick="FacultyDel(<?echo $CfFacId;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                        </td>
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
    </div>
</div>
