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
        <h1>ADD FOOD TO MENU..!</h1>
        <form action="{{url('/add_food')}}" method="post" enctype="multipart/form-data">
         @csrf   
        <div>
           <label>Title</label> 
             <input type="text" name="title" placeholder="Write a title" required>
            </div>

            <div>
           <label>Price</label> 
             <input type="text" name="price" placeholder="Write will be the Price" required>
            </div>

            <div>
           <label>Description</label> 
             <textarea type="text" name="description" placeholder="About Product" required></textarea>
            </div>

            <div>
           <label>Image</label> 
             <input type="file" name="image" required>
            </div>

            <div>
           <input class="btn btn-success" type="submit" value="Save">
            </div>
    </form>
        <h1>MENU BAR</h1>
        <table>
        <tr>
        <th>Title</th>
        <th>Price</th>
        <th>Description</th>
        <th>Image</th>
        <th>Action</th>

        </tr>
        @foreach($data as $data)
        <tr>
            <td>{{$data->title}}</td>
            <td>{{$data->price}}</td>
            <td>{{$data->description}}</td>
            <td><img width="100px" height="150px" src="/foodimage/{{$data->image}}"/></td>

            <td><a href="{{url('/delete_food',$data->id)}}" class="btn btn-danger">Delete</a>
            <a href="{{url('/edit_food',$data->id)}}" class="btn btn-secondary">Edit</a>
        </td>

            
        </tr>
        @endforeach
    </table>
        
    </div>
    @include('admin.script')
</body>
</html>
