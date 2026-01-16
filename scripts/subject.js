//If delete btn click, check sure to delete and go to server side
$(document).on("click",".subject-delete", function(){
    let btnDelete = $(this);
    let tr = btnDelete.parent().parent();
    let id =tr.attr('id');
    let status = confirm("Are you sure to delete?");
    if(status){
        console.log(id);
        $.ajax(
            {
                url :  "delete_subject.php",
                method : 'post',
                data : {id},
                success : function(response){
                    $result = JSON.parse(response);
                    if($result.status == "true"){
                      window.location.href = "subjects.php?msg=delete_success";
                    }else if($result.status == "false"){
                        alert("You can't delete");
                    }
                }
            }
        )
    }
  })

  //Search by name type
  $('.subject-search').click( function(){
    let data = $('#subject-search').val();
      searchData(data);
  })
  //This is search function.It will go to server side and receive response from server.
  function searchData(data){
      let tbody =$('.tbody');
      let teacherId =tbody.attr('aria-label');
      let page =tbody.attr('id');
      let pagination = $("#pagination");
      if(data.length > 0 ){
          pagination.children().hide();
      }else{
          pagination.children().show();
      }
      $.ajax({
      url : "search_subject.php",
      method : "post",
      data : {teacherId,data,page},
      success : function(response){
          tbody.children().remove();
          tbody.append(response);
      }
    })
  }
