<?php

namespace App\Http\Controllers\Gateway;

use App\Models\User;
use App\Models\Deposit;
use App\Constants\Status;
use App\Lib\FormProcessor;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\GatewayCurrency;
use App\Models\AdminNotification;
use App\Http\Controllers\Controller;
use App\Models\Milestone;

class PaymentController extends Controller
{
    public function paynow(Request $request, $id)
    {
        $request->validate([
            'payment' => 'required|in:1,2',
        ]);

        $milestone = Milestone::unFunded()->whereHas('escrow', function ($query) {
            $query->where('buyer_id', auth()->user()->id);
        })->with('deposit:milestone_id,status')->find($id);

        // dd($milestone);

        if ($milestone->deposit && $milestone->deposit->status == Status::PAYMENT_PENDING) {
            $notify[] = ['error', 'Payment for this milestone is pending now. Please wait for admin approval.'];
            return back()->withNotify($notify);
        }

        if (!$milestone) {
            $notify[] = ['error', 'Milestone not found'];
            return back()->withNotify($notify);
        }

        if ($milestone->escrow->status != 2) {
            $notify[] = ['error', 'You can only pay for a milestone when its escrow status is accepted'];
            return back()->withNotify($notify);
        }

        $user = auth()->user();

        if ($request->payment == 2) {
            if ($milestone->payment_status == 0) {
                $milestone->payment_type = 2;
            }
            $milestone->save();

            $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('status', 1);
            })->with('method')->orderby('method_code')->get();
            $pageTitle = 'Deposit Methods';
            $amount = $milestone->amount;

            return view($this->activeTemplate . 'user.payment.milestone', compact('gatewayCurrency', 'pageTitle', 'amount', 'milestone'));
        }

        if ($user->balance < $milestone->amount) {
            $notify[] = ['error', 'You have no sufficient balance'];
            return back()->withNotify($notify);
        }

        $user->balance -= $milestone->amount;
        $user->save();

        $transaction               = new Transaction();
        $transaction->user_id      = $user->id;
        $transaction->amount       = $milestone->amount;
        $transaction->post_balance = $user->balance;
        $transaction->charge       = 0;
        $transaction->trx_type     = '-';
        $transaction->remark       = "milestone_paid";
        $transaction->details      = 'Milestone amount paid';
        $transaction->trx          = getTrx();
        $transaction->save();

        $milestone->payment_status = 1;
        $milestone->payment_type = 1;
        $milestone->save();

        $escrow               = $milestone->escrow;
        $escrow->funded_amount += $milestone->amount;
        $escrow->save();

        $notify[] = ['success', 'Milestone amount paid successfully'];
        return back()->withNotify($notify);








        $buyer      = User::findOrFail($request->user_id);
        $milestone  = Milestone::with('escrow')->findOrFail($request->id);
        $seller      = User::findOrFail($milestone->escrow->seller_id);

        if ($request->payment == 1) {
            if ($buyer->balance < $milestone->amount) {
                $notify[] = ['error', 'Insufficient Balance'];
                return back()->withNotify($notify);
            }

            $milestone->escrow->funded_amount += $milestone->amount;
            $milestone->escrow->save();
            $buyer->balance            -= $milestone->amount;
            $transaction                = new Transaction();
            $transaction->user_id       = $buyer->id;
            $transaction->amount        = $milestone->amount;
            $transaction->charge        = $request->buyer_charge ?? 0;
            $transaction->trx           = getTrx();
            $transaction->details       = $transaction->amount . " " . "dollar funded by buyer";
            $transaction->post_balance  = $buyer->balance - $milestone->amount;

            if ($milestone->payment_status == 0) {
                $milestone->payment_status = 1;
                $milestone->payment_type = 1;
            }

            $transaction->save();
            $buyer->save();
            $milestone->save();

            if($milestone->escrow->funded_amount >= $milestone->escrow->amount + $milestone->escrow->buyer_charge){
                $seller->balance += $milestone->escrow->amount;
                $seller->save();
            }

            $notify[] = ['success', 'Payment Successfully'];
            return back()->withNotify($notify);
        } else {

            if ($milestone->payment_status == 0) {
                $milestone->payment_type = 2;
            }
            $milestone->save();

            $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('status', 1);
            })->with('method')->orderby('method_code')->get();
            $pageTitle = 'Deposit Methods';
            $amount = $milestone->amount;

            return view($this->activeTemplate . 'user.payment.milestone', compact('gatewayCurrency', 'pageTitle', 'amount', 'milestone'));
        }
    }
    public function deposit()
    {
        $gatewayCurrency = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->with('method')->orderby('method_code')->get();

        $pageTitle = 'Deposit Methods';

        return view($this->activeTemplate . 'user.payment.deposit', compact('gatewayCurrency', 'pageTitle'));
    }

    public function depositInsert(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0',
            'method_code' => 'required',
            'currency' => 'required',
        ]);


        $user = auth()->user();
        $gate = GatewayCurrency::whereHas('method', function ($gate) {
            $gate->where('status', Status::ENABLE);
        })->where('method_code', $request->method_code)->where('currency', $request->currency)->first();
        if (!$gate) {
            $notify[] = ['error', 'Invalid gateway'];
            return back()->withNotify($notify);
        }

        if ($gate->min_amount > $request->amount || $gate->max_amount < $request->amount) {
            $notify[] = ['error', 'Please follow deposit limit'];
            return back()->withNotify($notify);
        }

        $charge = $gate->fixed_charge + ($request->amount * $gate->percent_charge / 100);
        $payable = $request->amount + $charge;
        $final_amo = $payable * $gate->rate;

        $data = new Deposit();
        $data->user_id = $user->id;
        $data->milestone_id = $request->milestone_id ? $request->milestone_id : 0;
        $data->method_code = $gate->method_code;
        $data->method_currency = strtoupper($gate->currency);
        $data->amount = $request->amount;
        $data->charge = $charge;
        $data->rate = $gate->rate;
        $data->final_amo = $final_amo;
        $data->btc_amo = 0;
        $data->btc_wallet = "";
        $data->trx = getTrx();
        $data->try = 0;
        $data->status = 0;
        $data->save();
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }


    public function appDepositConfirm($hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Exception $ex) {
            return "Sorry, invalid URL.";
        }
        $data = Deposit::where('id', $id)->where('status', Status::PAYMENT_INITIATE)->orderBy('id', 'DESC')->firstOrFail();
        $user = User::findOrFail($data->user_id);
        auth()->login($user);
        session()->put('Track', $data->trx);
        return to_route('user.deposit.confirm');
    }


    public function depositConfirm()
    {
        $track = session()->get('Track');
        $deposit = Deposit::where('trx', $track)->where('status', Status::PAYMENT_INITIATE)->orderBy('id', 'DESC')->with('gateway')->firstOrFail();

        if ($deposit->method_code >= 1000) {
            return to_route('user.deposit.manual.confirm');
        }


        $dirName = $deposit->gateway->alias;
        $new = __NAMESPACE__ . '\\' . $dirName . '\\ProcessController';

        $data = $new::process($deposit);
        $data = json_decode($data);


        if (isset($data->error)) {
            $notify[] = ['error', $data->message];
            return to_route(gatewayRedirectUrl())->withNotify($notify);
        }
        if (isset($data->redirect)) {
            return redirect($data->redirect_url);
        }

        // for Stripe V3
        if (isset($data->session)) {
            $deposit->btc_wallet = $data->session->id;
            $deposit->save();
        }

        $pageTitle = 'Payment Confirm';
        return view($this->activeTemplate . $data->view, compact('data', 'pageTitle', 'deposit'));
    }


    public static function userDataUpdate($deposit, $isManual = null)
    {
        if ($deposit->status == 0 || $deposit->status == 2) {
            $deposit->status = 1;
            $deposit->save();

            $user = User::find($deposit->user_id);
            $user->balance += $deposit->amount;
            $user->save();

            $transaction = new Transaction();
            $transaction->user_id = $deposit->user_id;
            $transaction->amount = $deposit->amount;
            $transaction->post_balance = $user->balance;
            $transaction->charge = $deposit->charge;
            $transaction->trx_type = '+';
            $transaction->details = 'Deposit Via ' . $deposit->gatewayCurrency()->name;
            $transaction->trx = $deposit->trx;
            $transaction->remark = 'deposit';
            $transaction->save();

            if (!$isManual) {
                $adminNotification = new AdminNotification();
                $adminNotification->user_id = $user->id;
                $adminNotification->title = 'Deposit successful via ' . $deposit->gatewayCurrency()->name;
                $adminNotification->click_url = urlPath('admin.deposit.log', 'approved');
                $adminNotification->save();
            }

            notify($user, $isManual ? 'DEPOSIT_APPROVE' : 'DEPOSIT_COMPLETE', [
                'method_name' => $deposit->gatewayCurrency()->name,
                'method_currency' => $deposit->method_currency,
                'method_amount' => showAmount($deposit->final_amo),
                'amount' => showAmount($deposit->amount),
                'charge' => showAmount($deposit->charge),
                'rate' => showAmount($deposit->rate),
                'trx' => $deposit->trx,
                'post_balance' => showAmount($user->balance)
            ]);


            if ($deposit->milestone_id != 0) {

                $milestone = Milestone::find($deposit->milestone_id);

                if($milestone){
                    $user->balance -= $milestone->amount;
                    $user->save();

                    $transaction               = new Transaction();
                    $transaction->user_id      = $user->id;
                    $transaction->amount       = $milestone->amount;
                    $transaction->post_balance = $user->balance;
                    $transaction->charge       = 0;
                    $transaction->trx_type     = '-';
                    $transaction->details      = 'Milestone paid for ' . $milestone->escrow->title;
                    $transaction->trx          = getTrx();
                    $transaction->save();

                    $milestone->payment_status = 1;
                    $milestone->status         = 1;
                    $milestone->save();

                    $escrow               = $milestone->escrow;
                    $escrow->funded_amount += $milestone->amount;
                    $escrow->save();
                }
            }

        }
    }

    public function manualDepositConfirm()
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', Status::PAYMENT_INITIATE)->where('trx', $track)->first();
        if (!$data) {
            return to_route(gatewayRedirectUrl());
        }
        if ($data->method_code > 999) {

            $pageTitle = 'Deposit Confirm';
            $method = $data->gatewayCurrency();
            $gateway = $method->method;
            return view($this->activeTemplate . 'user.payment.manual', compact('data', 'pageTitle', 'method','gateway'));
        }
        abort(404);
    }

    public function manualDepositUpdate(Request $request)
    {
        $track = session()->get('Track');
        $data = Deposit::with('gateway')->where('status', Status::PAYMENT_INITIATE)->where('trx', $track)->first();
        if (!$data) {
            return to_route(gatewayRedirectUrl());
        }
        $gatewayCurrency = $data->gatewayCurrency();
        $gateway = $gatewayCurrency->method;
        $formData = $gateway->form->form_data;

        $formProcessor = new FormProcessor();
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $userData = $formProcessor->processFormData($request, $formData);


        $data->detail = $userData;
        $data->status = Status::PAYMENT_PENDING;
        $data->save();


        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $data->user->id;
        $adminNotification->title = 'Deposit request from '.$data->user->username;
        $adminNotification->click_url = urlPath('admin.deposit.details',$data->id);
        $adminNotification->save();

        notify($data->user, 'DEPOSIT_REQUEST', [
            'method_name' => $data->gatewayCurrency()->name,
            'method_currency' => $data->method_currency,
            'method_amount' => showAmount($data->final_amo),
            'amount' => showAmount($data->amount),
            'charge' => showAmount($data->charge),
            'rate' => showAmount($data->rate),
            'trx' => $data->trx
        ]);

        $notify[] = ['success', 'You have deposit request has been taken'];
        return to_route('user.deposit.history')->withNotify($notify);
    }


}
