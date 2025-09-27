<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Models\UniversityApplication;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, User $user)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Payment::active()->where("receiver_id", $user->id);

        if ($request->has("received_by")) {
            $builder->whereHas('receiver', function ($fac) use($request) {
                $fac->whereId($request->input("received_by"));
            });
        }

        $payments = $builder->orderBy($order_column, $sort)->paginate($per_page);
        
        return PaymentResource::collection($payments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request, User $user)
    {
        $data = $request->validated();
        $data['receiver_id'] = $user->id;

        $payment = Payment::create($data);
        return new PaymentResource($payment);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $setting = Payment::findOrFail($payment->id);

        return new PaymentResource($setting);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PaymentRequest $request, Payment $payment)
    {
        $data = $request->validated();

        $payment = Payment::findOrFail($payment->id);
        $payment->update($data);

        return new PaymentResource($payment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment = Payment::findOrFail($payment->id);
        $payment->update(['deleted' => true]);
        return new PaymentResource($payment);
    }

     /**
     * Display a listing of the resource.
     */
    public function checkPaymentStatus(Request $request)
    {
        $payment = Payment::active()->where("txn_code", $request->PRN)->first();

        if ($payment) {
            if ($payment->transaction_type = 'application_fee') {
                $applic = UniversityApplication::active()
                ->where('payment_ref_number', $payment->txn_code)
                ->first();

                if ($applic->draft) {
                    $applic->draft = false;
                    $applic->balance = $applic->amount_to_pay - $payment->amount;
                    $applic->save();
                }
            }
            return response()->json(["paid" => true]);
        }

        return response()->json(["paid" => false]);   
    }
}
