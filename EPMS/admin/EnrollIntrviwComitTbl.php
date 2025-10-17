<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>Panel Representative Post</th>
            <th>Name</th>
            <th>Mobile No.</th>
            <th>Email Id</th>
            <th>Address</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            $condition="";
            if($MemberId!=""){$condition=$condition." and MemberId='$MemberId'";}
            $sql="select * from ". TABLE_PANEL_LIST ." where AdvtId='$AdvtId' $condition";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                $MemberPost=get_val("select MemberPost from CtIntrviwPanelMaster where MemberId='$MemberId' limit 1","MemberPost");
                $FullName=$FirstName." ".$MidlName." ".$LastName;
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $MemberPost;?></td>
                    <td><?echo $FullName;?></td>
                    <td><?echo $RepMobNo;?></td>
                    <td><?echo $RepEmail;?></td>
                    <td><?echo $RepAdrs;?></td>

                    <td style="text-align:center">
                        <a href="#" onclick="EditRepresentative('<?echo $RepId;?>')" title="Edit"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick="DelRepresentative('<?echo $RepId;?>')" title="Delete"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    </td>
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="7">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>