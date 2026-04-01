<!DOCTYPE html>
<html>
   <head>
      <title>User Personal Details</title>
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
      <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      
      <script src="{{ asset('js/app.js') }}"></script>
      <script src="{{asset('js/jquery.min.js')}}"></script>
   </head>
   <body>
      <div class="container">
         <h1>User Personal Details</h1>
         <div class="topnav">
            <a href="add">Add User Personal Details
            </a>
            <a class="active" href="ajax-pagination">User Personal Details List
            </a>
            <div class="search-container">
               <input type="text"  id="search_value"  placeholder="Search.." name="search">
               <button  id="search" type="submit"><i class="fa fa-search"></i></button>
            </div>
         </div>
         <div id="tag_container">
            @include('presult')
         </div>
      </div>
      <script type="text/javascript">
         $(window).on('hashchange', function() {
            if (window.location.hash) {
            var page = window.location.hash.replace('#', '');
            if (page == Number.NaN || page <= 0) {
            return false;
            }else{
            getData(page);
            }
         }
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
            alert('No records found');
            });
         }
         $("document").ready(function(){
            
            $("#search").click(function(){
            var search_key=$('#search_value').val();
            $.ajax({
                url: 'ajax-pagination',
                type: "get",
                data: { search: search_key },
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(data){
                    $("#tag_container").empty().html(data);
                }
            });
        });
        });
      </script>
      <style>
         .topnav .search-container {
         float: right;
         }
      </style>
   </body>
</html>