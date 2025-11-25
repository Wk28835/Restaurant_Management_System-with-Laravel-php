<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;  
use App\Models\Food;
use App\Models\Reservation;
use App\Models\Chefs;
use App\Models\Order;  

class admincontroller extends Controller
{
    public function user(){
        
      //  if(Auth::id()==$id){
        $data=user::all();
        return view('admin.users',compact('data'));
        }
     //   else{
    //        return redirect('/login');
    //    }
    

    


    public function deleteuser($id){
        $data=user::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function foodmenu(){
        $data=food::all();
       
        return view('admin.foodmenu',compact('data'));
    }

    public function delete_food($id){
        $data=food::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function add_food(Request $request){

        $data= new food;

        //for image we have to write special type of code because we also want to save that image in folder
        $image= $request->image;
        
        $imagename= time().'.'.$image->getClientOriginalExtension();
        //below foodimage is the folder in public folder
            $request->image->move('foodimage',$imagename);

            $data->image=$imagename;
            //here $data->title = title from database to which we send user input data and $request->title = data coming from user input
            $data->title=$request->title;

            $data->price=$request->price;

            $data->description=$request->description;

            $data->save();

            return redirect()->back();


        
    }
//shows the data to a new page of that specific item which we have selected to update
    public function edit_food($id){
        
        $data=food::find($id);
        return view('admin.editfood',compact('data'));    

    }

    public function update_food(Request $request, $id){
        
        $data=food::find($id);
        $image= $request->image;
        
        $imagename= time().'.'.$image->getClientOriginalExtension();
        //below foodimage is the folder in public folder
            $request->image->move('foodimage',$imagename);

            $data->image=$imagename;
            //here $data->title = title from database to which we send user input data and $request->title = data coming from user input
            $data->title=$request->title;

            $data->price=$request->price;

            $data->description=$request->description;

            $data->save();
            //after saving data return to pervious page
            return redirect('/foodmenu');
    }

    public function reservation(Request $request){
        
        $data= new reservation;
       
            $data->name=$request->name;

            $data->email=$request->email;

            $data->phone=$request->phone;

            $data->guest=$request->guest;

            $data->date=$request->date;

            $data->time=$request->time;

            $data->message=$request->message;

            $data->save();
            //after saving data return to pervious page
            return redirect()->back();
    }

    public function view_reservation(){
        $data=reservation::all();
        return view('admin.view_reservation',compact('data'));
    }

    public function add_chefs(Request $request){

        $data= new chefs;

        $data->name=$request->name;

        $data->speciality=$request->speciality;

        $image= $request->image;
        
        $imagename= time().'.'.$image->getClientOriginalExtension();
        //below foodimage is the folder in public folder
             $request->image->move('chefimage',$imagename);

        $data->image=$imagename;
       
        $data->save();
        //after saving data return to pervious page
        return redirect()->back();
        
        return view('admin.admin_chefs',compact('data'));
    }

    public function view_chefs(){
        $data=chefs::all();
        return view('admin.admin_chefs',compact('data'));
    }

    public function delete_chefs($id){
        $data=chefs::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function edit_chefs($id){
        
        $data=chefs::find($id);
        return view('admin.edit_chefs',compact('data'));    

    }

    public function update_chefs(Request $request, $id){
        
        $data=chefs::find($id);
        $image= $request->image;
        
        $imagename= time().'.'.$image->getClientOriginalExtension();
        //below foodimage is the folder in public folder
            $request->image->move('chefimage',$imagename);

            $data->image=$imagename;
            //here $data->title = title from database to which we send user input data and $request->title = data coming from user input
            $data->name=$request->name;

            $data->speciality=$request->speciality;

            $data->save();
            //after saving data return to pervious page
            return redirect()->back();
    }
//below function is to view order status in admin panel
    public function order(){
        $data=order::all();

        return view('admin.order',compact('data'));
    }
//below function for search button in order status page of admin pannel
    public function search(Request $request){
        
        $search=$request->search;

        $data=order::where('name','Like','%'.$search.'%')->get();
//as we have using $data variable in foreach loop of order page therefore we have decalred variable above with same name
//...as $data if we change the name of above variable($data) in that case we have to create another blade.php page to use
        return view('admin.order',compact('data'));
    }

}

