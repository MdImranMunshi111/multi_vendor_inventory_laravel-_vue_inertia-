<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{


    function DashboardPage(Request $request)
    {
        $user_id=$request->header('id');
    //dd($user_id);//debug
        $product= Product::where('user_id',$user_id)->count();
          // dd($product);//debug
        $Category= Category::where('user_id',$user_id)->count();
    //dd( $Category);//debug  
        $Customer=Customer::where('user_id',$user_id)->count();
        // dd( $Customer);//debug  
        $Invoice= Invoice::where('user_id',$user_id)->count();
        //dd( $Invoice);//debug  
        $total=  Invoice::where('user_id',$user_id)->sum('total');
        // dd( $total);//debug
        $vat= Invoice::where('user_id',$user_id)->sum('vat');
        //  dd( $vat);//debug
        $payable =Invoice::where('user_id',$user_id)->sum('payable');
        $data=[
            'product'=> $product,
            'category'=> $Category,
            'customer'=> $Customer,
            'invoice'=> $Invoice,
            'total'=> round($total,2),
            'vat'=> round($vat,2),
            'payable'=> round($payable,2)
        ];

        return Inertia::render('DashboardPage',['list'=>$data]);
    }


}
