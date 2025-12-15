<?php

namespace App\Http\Controllers;
use App\Models\Customer;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function showCustomer(){
        

        $customers = Customer::all();
        return $customers;
    }
}
