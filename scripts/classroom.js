//If delete btn click, check sure to delete and go to server side
$(document).on("click",".classroom-delete", function(){
    let btnDelete = $(this);
    let tr = btnDelete.parent().parent();
    let id =tr.attr('id');
    let status = confirm("Are you sure to delete?");
    if(status){
        $.ajax(
            {
                url :  "delete_classroom.php",
                method : 'post',
                data : {id},
                success : function(response){
                    $result = JSON.parse(response);
                    if($result.status == "true"){
                      window.location.href = "classrooms.php?msg=delete_success";
                    }else if($result.status == "false"){
                        alert("You can't delete");
                    }
                }
            }
        )
    }
  })

//Search by Subject type
$(document).on('change','.subject',function(){
    let subject = $(this).val();
    let data = $('#classroom-search').val();
      searchClassroomPage(subject,data);
  });

  //Search by name type
  $('.classroom-search').click( function(){
    let subject = $('.subject').val();
    let data = $('#classroom-search').val();
      searchClassroomPage(subject,data);
  })
  //This is search function.It will go to server side and receive response from server.
  function searchClassroomPage(subject,data){
      let tbody =$('.tbody');
      let teacherId =tbody.attr('aria-label');
      let page =tbody.attr('id');
      let pagination = $("#pagination");
      if(data.length > 0 || subject.length > 0){
          pagination.children().hide();
      }else{
          pagination.children().show();
      }
      $.ajax({
      url : "search_classroom.php",
      method : "post",
      data : {teacherId,data,subject,page},
      success : function(response){
          tbody.children().remove();
          tbody.append(response);
      }
    })
  }
