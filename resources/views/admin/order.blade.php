<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      
        .navbar {
            width: 100%;
            background-color: #333;
            color: white;
            padding: 2px;
            position: fixed;
            top:2px;
        }

        .sidebar {
           
            background-color: #f4f4f4;
            position:absolute;
            
            /* Adjust this based on navbar height */
                
        }
            

        .design {
            
            text-align: center;
            position: relative;
            left:300px;
            top:60px;
            
        }
        table {
            display:flex;
            border: 2px solid skyblue;
            text-align: center;
            position: relative;
            left: 10px;
            padding-bottom:20px;
        }

        th {
            background-color: skyblue;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            color: white;
        }

        td {
            color: white; /* Changed to black for readability */
            padding: 5px;
            border: 1px solid skyblue;
        }
        h1{
            padding:5px;
            font: size 16px;
        }

         .btn {
            
            padding: 5px 10px;
            margin: 2px;
            text-decoration: none;
            color: white;
            border-radius: 3px;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-success {
            background-color: #28a745;
        }

        .btn-secondary {
            background-color: #6c757d;
        }
    </style>
    @include('admin.css')
</head>
<body>
    @include('admin.navbar')

    <div class="sidebar">
        @include('admin.sidebar')
    </div>

    <div class="design">
        
    </form>
        <h1>ORDER'S STATUS</h1>

        <form action="{{url('/search')}}" action="post" enctype="multipart/form-data">
        <div style="display: flex; justify-content: flex-end;">
            <input type="text" name="search" placeholder="Search Customer Name">
              
            <input type="submit" value="search" class="btn-success">

        </div>
        </form>

        <table>
        <tr>
        <th>Customer Name</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Food Item</th>
        <th>Quantity</th>
        <th>Item Price</th>
        <th>Total Price</th>
        
        <th>Action</th>

        </tr>
        @foreach($data as $data)
        <tr>
        <td>{{$data->name}}</td>
            <td>{{$data->phone}}</td>
            <td>{{$data->address}}</td>
            <td>{{$data->foodname}}</td>
            <td>{{$data->quantity}}</td>
            <td>{{$data->price}}$</td>
            <td>{{$data->price * $data->quantity}}$</td>
            

            
        </td>

            
        </tr>
        @endforeach
    </table>
        
    </div>
    @include('admin.script')
</body>
</html>
