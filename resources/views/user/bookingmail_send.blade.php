  <html>
    <head>
         <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        
    </head>
    <body>  
    <!--<div class="">-->
    <p style="margin-top:-10px">Anytime Travels Services Private Limited</p>
     <h2>New Order:{{ $order_id }}</h2>
    
    <h4>You received the following order from:  {{ $name }}</h4> 
    <h3>Order No:{{$order_id}}  </h3>
     <table class="table table-striped">   
        <thead style="background-color: #f1c61b;">
            <tr>     
                 <th>Product</th>
                 <th>Quantity</th>
                 <th>Price&nbsp;</th>
                 <th>Pickup Date</th> 
                 <th>Pickup Location</th> 
            </tr>
             </thead>
             <tbody>   
            <tr>
                <td>{{ $vehiclename }}</td>
                <td>&nbsp;1</td>
                <td>₹ {{ $price }}</td>
                <td>{{ $start_date }} {{ $start_time }}</td>
                <td>{{$startaddress}}</td>
            </tr>
            
        </tbody> 
    </table> 
    
     <table class="table table-striped">   
        <thead style="background-color: #f1c61b;">
            <tr>     
                 <th>Drop Date</th>
                 <th>Drop Location</th>
                 <th>Subtotal</th>
                 <th>Shipping</th> 
                 <!--<th>Payment Method</th> -->
                 <th>Total</th>
            </tr>
        </thead>
      <tbody>   
            <tr>
                <td>{{ $end_date }} {{ $end_time }}</td>
                <td>{{ $endaddress }}</td> 
                <td>₹ {{ $price }}</td>
                <td>Free Shipping</td>
                <!--<td></td>-->
                <td>₹ {{ $price }}</td>
            </tr> 
        </tbody> 
    </table> 
     <table class="table table-striped">   
        <thead style="background-color: #f1c61b;">
            <tr>     
                 <th>Billing Address</th>
                 <th>Shipping Address</th>
                 
            </tr>
        </thead>
      <tbody>   
            <tr>
                <tr>
                    <td>{{$name}}<br>{{ $mobile }}<br>{{ $email }}</td>  
                    <td>{{$name}}</td> 
                </tr>
            </tr> 
        </tbody> 
    </table>
    <!--</div>-->
     <h3>Congratulations For Booking.</h3>  
</body>
</html>