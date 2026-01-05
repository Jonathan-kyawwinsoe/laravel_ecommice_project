<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class paymentMethodController extends Controller
{
    //list payment method
    public function list()
    {
        $paymentMethods = Payment::orderBy('account_name', 'asc')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['account_name', 'account_number', 'type'], 'like', '%' . request('searchKey') . '%');
            })->paginate(4);
        return view('admin.payment.list', compact('paymentMethods'));
    }

    // create payment method
    public function create(Request $request)
    {
        $this->ckeckvalidation($request);
        Payment::create([
            'account_name'   => $request->accountName,
            'account_number' => $request->accountNumber,
            'type'           => $request->type,
        ]);
        Alert::success('Success Title', 'Payment method created successfully');
        return back();
    }
    // delete payment method
    public function delete($id)
    {
        Payment::where('id', $id)->delete();
        Alert::success('Success Title', 'Payment method deleted successfully');
        return back();
    }

    // edit payment method
    public function edit($id)
    {
        $paymentMethod = Payment::where('id', $id)->first();
        return view('admin.payment.edit', compact('paymentMethod'));
    }

    // update payment method
    public function update(Request $request, $id)
    {
        $request['id'] = $id;
        $this->ckeckvalidation($request);
        Payment::where('id', $request->id)->update([
            'account_name'   => $request->accountName,
            'account_number' => $request->accountNumber,
            'type'           => $request->type,
        ]);
        Alert::success('Success Title', 'Payment method updated successfully');
        return to_route('payment.list');
    }

    // validation check
    private function ckeckvalidation($request)
    {
        $rule = [
            'accountName'   => 'required',
            'accountNumber' => 'required',
            'type'          => 'required',
        ];
        $message = [
            'accountName'   => 'အကောင့်အမည် လိုအပ်ပါသည်။',
            'accountNumber' => 'အကောင့်နံပါတ် လိုအပ်ပါသည်။',
            'type'          => 'အမျိုးအစား လိုအပ်ပါသည်။',
        ];
        $request->validate($rule, $message);
    }
}
