<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Models\Escrow;
use App\Models\Message;
use App\Models\Milestone;
use App\Models\Transaction;
use App\Models\User;

use Illuminate\Support\Facades\Validator;

class EscrowController extends Controller
{
    public function index($status = 'all')
    {
        $admin = auth()->guard('admin')->user();

        $query = Escrow::searchable(['title', 'category:name', 'escrow_number'])->with('category','seller','buyer')->latest();

        switch ($status) {
            case 'accepted':
                $query->where('status', 2);
                break;
            case 'not_accepted':
                $query->where('status', 0);
                break;
            case 'dispatched':
                $query->where('status', 1);
                break;
            case 'disputed':
                $query->where('status', 3);
                break;
            case 'canceled':
                $query->where('status', 4);
                break;
            case 'all':
                $query->whereIn('status', [0,1,2,3,4]);
                break;
            default:

                break;
        }

        $items = $query->paginate(getPaginate());

        if (request()->ajax()) {
            return response()->json([
                'html' => view('Admin::components.tables.escrow_data', compact('items'))->render(),
                'pagination' => $items->hasPages() ? view('Admin::components.pagination', compact('items'))->render() : '',
            ]);
        }

        $pageTitle = ucfirst($status) . ' Escrows';
        return view('Admin::escrow.index', compact('items', 'pageTitle'));
    }


    public function action(Request $request)
    {
        $request->validate([
            'seller_amount' => 'required|numeric',
            'buyer_amount'  => 'required|numeric',
            'escrow_id'            => 'required|exists:escrows,id',
            'status'        => 'required|in:1,4',
        ]);


        $escrow = Escrow::disputed()->findOrFail($request->escrow_id);
        $charge = $escrow->funded_amount - ($request->seller_amount + $request->buyer_amount);


        if ($charge < 0) {
            $notify[] = ['error', 'You couldn\'t transact greater than funded amount'];
            return back()->withNotify($notify);
        }

        $escrow->status         = $request->status;
        $escrow->dispute_charge = $charge;
        $buyer                  = $escrow->buyer;
        $seller                 = $escrow->seller;
        $trx                    = getTrx();
        $escrow->save();

        if ($request->buyer_amount) {
            $buyer->balance += $request->buyer_amount;
            $buyer->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $buyer->id;
            $transaction->amount       = $request->buyer_amount;
            $transaction->post_balance = $buyer->balance;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->remark       = "escrow_amount_refunded";
            $transaction->details      = 'Disputed escrow amount refunded';
            $transaction->trx          = $trx;
            $transaction->save();
        }

        if ($request->seller_amount) {
            $seller->balance += $request->seller_amount;
            $seller->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $seller->id;
            $transaction->amount       = $request->seller_amount;
            $transaction->post_balance = $seller->balance;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->remark       = "escrow_amount_received";
            $transaction->details      = 'Disputed escrow amount added';
            $transaction->trx          = $trx;
            $transaction->save();
        }

        $shortCodes = [
            'title'         => $escrow->title,
            'amount'        => showAmount($escrow->amount, 2),
            'total_fund'    => showAmount($escrow->funded_amount, 2),
            'seller_amount' => showAmount($request->seller_amount, 2),
            'buyer_amount'  => showAmount($request->buyer_amount, 2),
            'charge'        => showAmount($charge, 2),
            'trx'           => $trx,
            'post_balance'  => showAmount($buyer->balance, 2),
        ];

        notify($buyer, 'ESCROW_DISPUTED_ACTION', $shortCodes);
        notify($seller, 'ESCROW_DISPUTED_ACTION', $shortCodes);

        $conversation         = $escrow->conversation;
        $conversation->status = 0;
        $conversation->save();

        $notify[] = ['success', 'Escrow action taken successfully'];
        return back()->withNotify($notify);
    }




    public function details($id)
    {
        $pageTitle      = "Escrow Details";
        $escrow       = Escrow::with('conversation', 'conversation.messages', 'conversation.messages.sender', 'conversation.messages.admin')->findOrFail($id);
        $milestone      = Milestone::where('escrow_id',$id);
        $created        = $milestone->sum('amount');
        $funded        = $milestone->where('payment_status',1)->sum('amount');
        $unfunded       = $created - $funded ;
        $rest_amount    = ($escrow->amount + $escrow->buyer_charge)-$escrow->funded_amount;

        $conversation = $escrow->conversation;
        $messages     = $conversation->messages;


        return view('admin.escrow.details',compact('pageTitle','escrow','created','funded','unfunded','rest_amount', 'conversation', 'messages'));
    }


    public function milestone($id)
    {
        $pageTitle = "Escrow Milestone";
        $escrow      = Escrow::where('id',$id)->first();
        $milestones  = Milestone::where('escrow_id',$escrow->id)->orderBy('created_at','desc')->paginate(getPaginate());

        return view('admin.escrow.milestone',compact('pageTitle','escrow','milestones'));
    }



    public function replyMessage(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'conversation_id' => 'required',
            'message'         => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['error' => $validate->errors()]);
        }

        $conversation = Conversation::where('status', 1)->where('id', $request->conversation_id)->first();

        if (!$conversation) {
            return response()->json(['error' => ['Conversation not found']]);
        }

        $escrow = $conversation->escrow;

        if ($escrow->status != 3) {
            return response()->json(['error' => ['You couldn\'t attend to this conversation']]);
        }

        $message                  = new Message();
        $message->admin_id        = auth()->guard('admin')->id();
        $message->conversation_id = $conversation->id;
        $message->message         = $request->message;
        $message->save();

        return [
            'created_diff' => $message->created_at->diffForHumans(),
            'created_time' => $message->created_at->format('h:i A'),
            'message'      => $message->message,
        ];
    }

    public function fetchMessage(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'conversation_id' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['error' => $validate->errors()]);
        }

        $conversation = Conversation::findOrFail($request->conversation_id);
        $messages     = Message::where('conversation_id', $conversation->id)->with('sender', 'admin')->get();
        $escrow       = $conversation->escrow;

        return view('admin.escrow.message', compact('messages', 'escrow'));
    }

}
