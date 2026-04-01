
<table class="table table-bordered">
@if(!$data->isEmpty())
<thead>
<tr>
<th width="100px">ID</th>
<th width="200px">Created</th>
<th>Customer Details</th>
</tr>
</thead>
<tbody>

@foreach ($data as $value)
<tr>
<td>{{ $value->id }}</td>
<td>{{ $value->created_at }}</td>
<td>
<table><tr><th>Customer ID</th><th>Customer Name</th><th>Email</th><th>Phone number</th><th>Addressr</th><th>Status</th></tr>
    @php
    $key=array_keys($value->data['customer_name']);
    foreach($key as $val){
        $status=$value->data['status'][$val]==1?'Active':'In-Active';
        @endphp
        <tr><td>{{$value->data['emp_id'][$val]}}</td><td>{{$value->data['customer_name'][$val]}}</td><td>{{$value->data['customer_email'][$val]}}</td><td>{{$value->data['customer_mobile'][$val]}}</td><td>{{$value->data['address'][$val]}}</td><td>{{$status}}</td></tr>
    @php
    }
    

    @endphp
    
      
</table>
</td>
</tr>
@endforeach
@else
      <table><tr><th>There is no user found</th></tr></table>
      @endif
</tbody>

</table>
<table>
   <tr>
   <td colspan = '2'>
   {{ $data->links(('pagination::bootstrap-4')) }}
   </td>
</tr>
</table>
