      <script type="text/javascript">
                        var randomScalingFactor = function() {
                            return Math.round(Math.random() * 100);
                        };

                        var config = {
                            type: 'doughnut',
                            data: {
                                datasets: [{
                                    data: [
                                        <?for ($i=0; $i<$Count;$i++){ ?>

                                            <?echo $ArrCasteIdCnt[$i]; ?>,
                                        <? } ?>
                                    ],
                                    backgroundColor: [
                                        "#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2"
                                        
                                    ],
                                    label: 'Dataset 1'
                                }],
                                labels: [<? $Comma=",";
                                    for ($i=0; $i<$Count;$i++){
                                 ?>
                                    '<?echo $ArrCastenameCnt[$i];?>',
                                <?} ?>]
                            },
                            options: {
                                responsive: true,
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: true,
                                    text: 'Caste'
                                },
                                animation: {
                                    animateScale: true,
                                    animateRotate: true
                                }
                            }
                        };
                         var fac = {
                            type: 'doughnut',
                            data: {
                                datasets: [{
                                    data: [
                                        <?for ($i=0; $i<$FacCnt;$i++){ ?>

                                            <?echo $ArrFacultyCount[$i]; ?>,
                                        <? } ?>
                                    ],
                                    backgroundColor: [
                                        "#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2","#46c35f","#E91E63","#6610f2"
                                        
                                    ],
                                    label: 'Dataset 1'
                                }],
                                labels: [<? $Comma=",";
                                    for ($i=0; $i<$FacCnt;$i++){
                                 ?>
                                    '<?echo $ArrFacNameCnt[$i];?>',
                                <?} ?>]
                            },
                            options: {
                                responsive: true,
                                legend: {
                                    position: 'bottom',
                                },
                                title: {
                                    display: true,
                                    text: 'Faculty'
                                },
                                animation: {
                                    animateScale: true,
                                    animateRotate: true
                                }
                            }
                        };

                        window.onload = function() {
                            var ctx = document.getElementById('chart-area').getContext('2d');
                             var ctxf = document.getElementById('chart-area2').getContext('2d');
                            window.myDoughnut = new Chart(ctx, config);
                            window.myDoughnut = new Chart(ctxf, fac);
                        };
                        var colorNames = Object.keys(window.chartColors);
                  </script>