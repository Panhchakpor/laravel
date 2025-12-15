<?php

namespace App\Http\Controllers\API;

use App\Models\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerApiController extends Controller
{
    public function index()
    {
        
        return Customer::orderBy('updated_at', 'DESC')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'nullable',
            'tel' => 'nullable',
        ]);

        return Customer::create($data);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'nullable',
            'tel' => 'nullable',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($data);

        return $customer;
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return response()->json(['message' => 'deleted']);
    }
}
