
<html>

<head>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
      <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
       <title>View Student Records</title>
   <script src="{{ asset('js/app.js') }}"></script>
   <script src="{{asset('js/jquery.min.js')}}"></script>
</head>

<body>
<div class="topnav">
 <a href="add">Add User Personal Details
 </a>
 <a class="active" href="list">User Personal Details List
 </a>
 <div class="search-container">
      <input type="text"  id="search_value"  placeholder="Search.." name="search">
      <button  id="search" type="submit"><i class="fa fa-search"></i></button>
    
  </div>
</div>

   
   <table border = 1 class='table table-bordered table-hover' id="append_data">
      <tr>
         <th>ID</th>
         <th>Created</th>
         <th>Customer Details</th>
        
      </tr>
   </table>
   
   <table>
   <tr>
  <div id="pagination"></div>
   </table>

   <script>
      
        
        $("document").ready(function(){
            var search_key=$('#search').val();
            $.ajax({
                url: "ajax/list",
                type: "POST",
                contentType: "application/json; charset=utf-8",
               
                data: { search_key: search_key },
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(data){
                   // console.log(data.pagination);
                $("#append_data").append(data.table);
                $("#pagination").append(data.pagination);
                }
            });
        });
        $("document").ready(function(){
            
            $("#search").click(function(){
                $("#append_data").find("tr:gt(0)").remove();
               // $('#append_data').closest('tr').remove()
            var search_key=$('#search_value').val();
            $.ajax({
                url: "ajax/list",
                type: "POST",
                data: { search: search_key },
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(data){
                $("#append_data").append(data.table);
                $("#pagination").append(data.pagination);
                }
            });
        });
        });
        $(document).ready(function()
         {
            $(document).on('click', '.pagination a',function(event)
            {
               
                event.preventDefault();
                $('li').removeClass('active');
                $(this).parent('li').addClass('active');
                var myurl = $(this).attr('href');
                var page=$(this).attr('href').split('page=')[1];
                getData(page);
            });
         });
         function getData(page){
         $.ajax(
            {
            url: '?page=' + page,
            type: "get",
            datatype: "html"
            }).done(function(data){
            $("#tag_container").empty().html(data);
            location.hash = page;
            }).fail(function(jqXHR, ajaxOptions, thrownError){
            alert('No response from server');
            });
         }

   </script>
</body>
<style>
    .topnav .search-container {
  float: right;
}

    </style>
</html>

