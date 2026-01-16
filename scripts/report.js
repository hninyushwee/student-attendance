$(document).ready(function(){
   $('#report-classroom, #month').change(function(e){
    let class_id = $('#report-classroom').val();
    console.log(class_id);
    let month = $('#month').val();
    location.replace(`../views/report.php?class_id=${class_id}&month=${month}`);
   })
})
