<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Lib\GoogleAuthenticator;
use App\Models\Form;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\Transaction;
use App\Models\Escrow;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        $pageTitle                  = 'Dashboard';
        $user                       = auth()->user();
        $user['balance']            = $user->balance;
        $user['total_deposit']    = Deposit::where('user_id',$user->id)->sum('amount');
        $user['total_withdraw']   = Withdrawal::where('user_id',$user->id)->sum('amount');
        $query   = SupportTicket::where('user_id',$user->id);
        $user['total_ticket']   = $query->where('status',0)->count();
        $user['close_ticket']   = $query->where('status',3)->count();
        $user['reply_ticket']   = $query->where('status',2)->count();

        $escrows = Escrow::selectRaw('status, COUNT(*) as count')
                            ->where('seller_id', auth()->user()->id)
                            ->orWhere('buyer_id', auth()->user()->id)
                            ->groupBy('status')
                            ->pluck('count', 'status');

        $escrow['total']        = $escrows->sum();
        $escrow['not_accepted'] = $escrows->get(0,0);
        $escrow['running']      = $escrows->get(2,0);
        $escrow['dispatched']   = $escrows->get(1,0);
        $escrow['disputed']     = $escrows->get(3,0);
        $escrow['canceled']     = $escrows->get(4,0);

        $escrows = Escrow::
        with('seller', 'buyer', 'category')
        ->where('seller_id', auth()->user()->id)
        ->orWhere('buyer_id', auth()->user()->id)
        ->orderBy('id', 'desc')
        ->take(10)
        ->get();
        return view('UserTemplate::dashboard', compact('pageTitle','user','escrow','escrows'));
    }

    public function depositHistory(Request $request)
    {
        $pageTitle = 'Deposit History';
        $deposits = auth()->user()->deposits();
        if ($request->search) {
            $deposits = $deposits->where('trx',$request->search);
        }
        $deposits = $deposits->with(['gateway'])->orderBy('id','desc')->paginate(getPaginate());
        return view('UserTemplate::deposit_history', compact('pageTitle', 'deposits'));

    }

    public function show2faForm()
    {
        $general = gs();
        $ga = new GoogleAuthenticator();
        $user = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . $general->site_name, $secret);
        $pageTitle = '2FA Setting';
        return view('UserTemplate::twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'key' => 'required',
            'code' => 'required',
        ]);
        $response = verifyG2fa($user,$request->code,$request->key);
        if ($response) {
            $user->tsc = $request->key;
            $user->ts = 1;
            $user->save();
            $notify[] = ['success', 'Google authenticator activated successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $user = auth()->user();
        $response = verifyG2fa($user,$request->code);
        if ($response) {
            $user->tsc = null;
            $user->ts = 0;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator deactivated successfully'];
        } else {
            $notify[] = ['error', 'Wrong verification code'];
        }
        return back()->withNotify($notify);
    }

    public function transactions(Request $request)
    {
        $pageTitle = 'Transactions';
        $remarks = Transaction::distinct('remark')->where('user_id', auth()->id())->orderBy('remark')->get('remark');

        $transactions = Transaction::where('user_id',auth()->id())->searchable(['trx', 'amount'])->dateFilter()->filter(['trx_type', 'remark'])->latest()->paginate(getPaginate());
        return view('UserTemplate::transactions', compact('pageTitle','transactions','remarks'));
    }

    public function attachmentDownload($fileHash)
    {
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $general = gs();
        $title = slug($general->site_name).'- attachments.'.$extension;
        $mimetype = mime_content_type($filePath);
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function userData()
    {
        $user = auth()->user();
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }
        $pageTitle = 'User Data';
        return view('UserTemplate::user_data', compact('pageTitle','user'));
    }

    public function userDataSubmit(Request $request)
    {
        $user = auth()->user();
        if ($user->reg_step == 1) {
            return to_route('user.home');
        }
        $request->validate([
            'firstname'=>'required',
            'lastname'=>'required',
        ]);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->address = [
            'country'=> $user->address->country,
            'address'=>$request->address,
            'state'=>$request->state,
            'zip'=>$request->zip,
            'city'=>$request->city,
        ];
        $user->reg_step = 1;
        $user->save();

        $notify[] = ['success','Registration process completed successfully'];
        return to_route('user.home')->withNotify($notify);

    }

}
