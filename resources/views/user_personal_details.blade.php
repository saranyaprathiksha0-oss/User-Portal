<html>
   <head>
   <title>User Personal Details</title>
      <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
      <script src="{{ asset('js/app.js') }}"></script>
      <script src="{{asset('js/jquery.min.js')}}"></script>
      <script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validation-unobtrusive/3.2.6/jquery.validate.unobtrusive.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.0/js/tether.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
<script src="http://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/additional-methods.min.js"></script>
<link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   </head>
   <body>
     
   <div class="container">
      <h1>User Personal Details</h1>
            <div class="topnav">
            <a class="active"  href="add">Add User Personal Details
            </a>
            <a href="ajax-pagination">User Personal Details List
            </a>
         </div>
         @if(Session::has('flash_message'))
        <div class="alert alert-success" id="add_success">
            {{ Session::get('flash_message') }}
        </div>
        
      @endif
      <form id="personal_details" action = "{{ route('store') }}" method = "post">
         <input type = "hidden" name = "_token" value = "<?php echo csrf_token(); ?>">
        
         <div class="container interfacesIx">
         @if($errors->any())
         
           
         @foreach ($errors->all() as $error)
         <div class="error">{{$error}}</div>
     @endforeach

         
            @endif
            <div class="row">
               <div class="form-group col">
                  <label for="customer_name">Name:
                  </label>
                  {!! Form::input('text', 'customer_name[]', null, ['class' => 'form-control customer_name', 'id'=>"customer_name_1"]) !!}           
               </div>
               <div class="form-group col">
                  <label for="emp_id">Employee ID:
                  </label>
                  {!! Form::input('text', 'emp_id[]', null, ['class' => 'form-control id-valid', 'id'=>"emp_id_1"]) !!}           
               </div>
               <div class="form-group col">
                  <label for="customer_mobile">Mobile Number:
                  </label>
                  {!! Form::input('text','customer_mobile[]', null, ['class' => 'form-control mobile-valid','min' => 0,'digits'=>10, 'id'=>"customer_mobile_1"]) !!}
               </div>
            </div>
            <div class="row">
               <div class="form-group col">
                  <label for="customer_email">Email:
                  </label>
                  {!! Form::input('text', 'customer_email[]', null, ['class' => 'form-control email-valid', 'id'=>"customer_email_1"]) !!}
               </div>
               <div class="form-group col">
                  <label for="address">Address:
                  </label>
                  {!! Form::textarea('address[]',null,['class'=>'form-control', 'rows' => 2, 'cols' => 40, 'id'=>"address_1"]) !!}
               </div>
               <div class="form-group col">
               <label for="status">Status:
                  </label>
                  <br>
                  {{ Form::checkbox('status[]', '1', true) }}
                  {{ Form::label('Active') }}
                  <br>
                  {{ Form::checkbox('status[]', '0', false) }}
                  {{ Form::label('In-Active') }}
               </div>
            </div>
            <div class="column-line"></div>
         </div>
         <br>
         <div class="form-group col">
            <input type = 'submit' id="add_user_details" class="btn btn-primary" value = "Add"/>
      </form>
      <button type="button" name="addInterfacesIx" class="btn btn-primary" id="addInterfacesIx" ><i class="fa fa-plus" aria-hidden="true"></i></button>
      </div>
     
   </body>
   </div>
</html>
<script>
   
  
  
    
    $(document).ready(function() {
      jQuery(($) => {
   $('#addInterfacesIx').click(function() {
     
    $('.interfacesIx:first').clone().insertAfter('.interfacesIx:last');
   });
   });
     

});     
$(document).ready(function() {
   $("#personal_details").validate({
   rules: {
           "customer_name[]": {
              required: true,
           },
           "emp_id[]": {
              required: true,
              digits: true,
              maxlength:5,
              min:0
           },
           'customer_mobile[]': {
              required: true,
              digits: true,
              maxlength:10,
              min:0
           },
           'customer_email[]': {
              required: true,
              email: true
           },
           'address[]': {
              required: true
           },
           'status[]': {
              required: true
           }
        },
});   }); 

   $("document").ready(function(){
    setTimeout(function(){
       $("#add_success").remove();
       @php 
      Illuminate\Support\Facades\Session::forget('flash_message');   
       @endphp
    }, 2000 ); 
   
   });
   
</script>
<style>
   .column-line {
    border-bottom: 4px double #333;
    padding: 10px 0;
}
.error {
  color: #F00;
  background-color: #FFF;
}

   </style>