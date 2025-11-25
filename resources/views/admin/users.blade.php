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
            

        table {
            border: 2px solid skyblue;
            text-align: center;
            position: relative;
            left: 300px;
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

    <div class="content">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
               
            </tr>
            @foreach($data as $data)
            <tr>               
                <td>{{$data->name}}</td>
                <td>{{$data->email}}</td>
                
                <td>{{$data->phone}}</td>
                <td>{{$data->address}}</td>
                
                <td><a href="{{url('/deleteuser',$data->id)}}" class="btn btn-danger">Delete</a></td>
                
            </tr>
            @endforeach
        </table>
    </div>

    @include('admin.script')
</body>
</html>
