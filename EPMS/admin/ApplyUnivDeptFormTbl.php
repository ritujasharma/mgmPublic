<?
require("../shared/shared_files.php");
?>
<div class="table-responsive">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">No.</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?
            $Sql=""; 
            $Result=fexecute($Sql);
            $Count=0;
            while($Row=farray_fetch($Result))
            {
                extract($Row);
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$Count; ?></td>
                    <td></td>
                </tr>
            <?
            }
            if($Count==0)
            {
            ?>
                <tr>
                    <td colspan="13" style="text-align:center; color:red;">No Records Found...!</td>
                </tr>
            <?
            }
            ?>
        </tbody>
    </table>
</div>