@forelse ($items as $loop=>$item)
    <tr>
        <td>{{$loop->iteration}}</td>
        <td>{{__($item->title)}}</td>
        <td>{{__($item?->category?->name)}}</td>
        <td> {{__($item->escrow_number)}} </td>
        <td>
            @if ($item->seller_id == 0)
                {{__($item->mail_invitation)}}
            @else
            {{__($item?->seller?->firstname ?? '')}} {{__($item?->seller?->lastname ?? '')}} <br>
            <a href="{{route('admin.users.detail',$item?->seller?->id)}}">@lang('@'){{__($item?->seller?->username ?? '')}}</a>

            @endif
        </td>
        <td>
            @if ($item->buyer_id == 0)
                {{__($item->mail_invitation)}}
            @else
                {{__($item?->buyer?->firstname ?? '')}} {{__($item?->buyer?->lastname ?? '')}} <br>
                <a href="{{route('admin.users.detail',$item?->buyer?->id)}}">@lang('@'){{__($item?->buyer?->username ?? '')}}</a>
            @endif
        </td>
        <td>{{$general->cur_sym}}{{showAmount($item->amount)}}</td>
        <td>{{$general->cur_sym}}{{showAmount($item->charge)}}</td>
        <td>
            @if ($item->charge_sender ==1)
                @lang('Seller')
            @elseif($item->charge_sender ==2)
                @lang('Buyer')
            @else
                @lang('Buyer (50%) - Seller(50%)')
            @endif
        </td>

        <td>
            @if($item->status == 0)
            <span class="badge bg-secondary text-white">@lang('Not Accepted')</span>
            @elseif($item->status == 1)
            <span class="badge bg-info text-white">@lang('Dispatched')</span>
            @elseif($item->status == 2)
            <span class="badge bg-success text-white">@lang('Accepted')</span>
            @elseif($item->status == 3)
            <span class="badge bg-warning text-white">@lang('Disputed')</span>
            @elseif($item->status == 4)
            <span class="badge bg-danger text-white">@lang('Canceled')</span>
            @endif
        </td>
        <td>
            <a href="{{route('admin.escrow.details',$item->id)}}" class="btn btn-sm"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>
@empty
    <tr>
        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
    </tr>
@endforelse
