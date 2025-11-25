<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Food; 
use App\Models\Chefs;
use App\Models\cart;
use App\Models\Order;  
class homecontroller extends Controller
{
    public function index(){
        $data=food::all();

        $data2=chefs::all();
        
        //below two line are used to count and show number of product added to cart at cart button
        //similarly some php function are applied to cart button at navbar section of home page
        $user_id=Auth::id();

        $count=cart::where('user_id',$user_id)->count();

        return view('home',compact('data','data2','count'));
    }

    public function admin(){
        $data=user::all();
        return view('admin.users',compact('data'));
    }

    public function home(){

        $data=food::all();
        
        $data2=chefs::all();

        
        $user_id=Auth::id();

        //below two line are used to count and show number of product added to cart at cart button
        //similarly some php function are applied to cart button at navbar section of home page
        $count=cart::where('user_id',$user_id)->count();

        return view('home',compact('data','data2','count'));
    }

    public function add_cart(Request $request,$id){
//when user click on add to cart button if user is logged in it will add food to cart ifnot it will take him to login page
        if(Auth::id()){

            $user_id=Auth::id();

            $food_id=$id;

            $quantity=$request->quantity;

            $cart=new cart;

            $cart->user_id=$user_id;

            $cart->food_id=$food_id;

            $cart->quantity=$quantity;

            $cart->save();



            return redirect()->back();
        }
        else{
            return redirect('/login'); 
        }

    }

    public function mycart(Request $request,$id){

    //below if condition is used because user id is show when user goes to cart section user id appear in url e.g 4 and when
    //someone try to change that id in url to 5 or 6 or 3 it show the data of that user whose id is 5 or 6 or 3 so its a error
    // in coding so to remove that error we have used if condition that if the user who is login and whose id is equal to
    //that id appears in url then it show the below data otherwise it returns back if someone try to attempt any change in url id 

        if(Auth::id()==$id){

    //in cart table we only have food id and user id now we want that corresponding food name which is availbe in food 
    //table so for that we have to connect cart table and food table
    
    //in below syntax for specific user_id we join food_id available in cart table with food.id availble in food table
    
    $data=cart::where('user_id',$id)->join('food','carts.food_id','food.id')->get();

    //as we have joined tables so we faced issue while deleting product from cart with normal method 
    //therfore in below syntax we combine data of two tables and then delete them in next function

    $data2=cart::select('*')->where('user_id','=',$id)->get();

         //below two line are used to count and show number of product added to cart at cart button
        //similarly some php function are applied to cart button at navbar section of home page
        $user_id=Auth::id();

        $count=cart::where('user_id',$user_id)->count();

        return view('mycart',compact('count','data','data2'));
    }
    else{
        return redirect()->back();
    }

    }

    public function delete_cart($id){
        $data=cart::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function submit_order(Request $request){

        $data= new Order;

        $data->foodname=$request->title;

        $data->price=$request->price;

        $data->quantity=$request->quantity;

        $data->name=$request->name;

        $data->phone=$request->phone;

        $data->address=$request->address;

        $data->save();

        return redirect()->back();
    }
}
