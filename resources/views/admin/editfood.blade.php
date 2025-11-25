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
        <h1>UPDATE FOOD TO MENU..!</h1>
        <form action="{{url('/update_food',$data->id)}}" method="post" enctype="multipart/form-data">
         @csrf   
        <div>
           <label>Title</label> 
             <input type="text" name="title" value={{$data->title}} required>
            </div>

            <div>
           <label>Price</label> 
             <input type="text" name="price" value={{$data->price}} required>
            </div>

            <div>
           <label>Description</label> 
             <textarea type="text" name="description" required>{{$data->description}}</textarea>
            </div>

            <div>
           <label>Old Image</label> 
             <img height="200px" width="200px" src="/foodimage/{{$data->image}}">
            </div>

            <div>
           <label>New Image</label> 
             <input type="file" name="image" required>
            </div>

            <div>
           <input class="btn btn-success" type="submit" value="Save">
            </div>
    </form>
        
        
        
    </div>
    @include('admin.script')
</body>
</html>