@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4 mb-none-30">

        <div class="col-md-6">
            <div class="card br--solid radius--base bg--white mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6>{{ __($escrow->title) }} </h6>
                        <a href="{{ route('admin.escrow.milestone', $escrow->id) }}"
                            class="btn btn-outline-primary text-end">@lang('Milestones')</a>
                    </div>
                </div>
                <div class="card-body">

                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Buyer')</span>
                            <span>
                                @if ($escrow->buyer_id != 0)
                                    {{ __($escrow?->buyer?->firstname ?? '') }}_{{ __($escrow?->buyer?->lastname ?? '') }}
                                @else
                                    {{ __($escrow->mail_invitation) }}
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Seller')</span>
                            <span>
                                @if ($escrow->seller_id != 0)
                                    {{ __($escrow?->seller?->firstname ?? '') }} {{ __($escrow?->seller?->lastname ?? '') }}
                                @else
                                    {{ __($escrow->mail_invitation) }}
                                @endif
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Amount')</span>
                            <span>{{ showAmount($escrow->amount) }} {{ $general->cur_text }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Charge')</span>
                            <span>{{ showAmount($escrow->charge) }} {{ $general->cur_text }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Payer of Charges')</span>
                            <span>
                                <span class="badge badge--primary">
                                    @if ($escrow->charge_sender == 1)
                                        @lang('Seller')
                                    @elseif($escrow->charge_sender == 2)
                                        @lang('Buyer')
                                    @else
                                        @lang('Seller(50%) - Buyer(50%)')
                                    @endif
                                </span>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Status')</span>
                            <span>
                                <span class="badge badge--primary">
                                    @if ($escrow->status == 0)
                                        @lang('Not accepted')
                                    @elseif($escrow->status == 1)
                                        @lang('Dispatched')
                                    @elseif($escrow->status == 2)
                                        @lang('Accepted')
                                    @elseif($escrow->status == 3)
                                        @lang('Disputed')
                                    @elseif($escrow->status == 4)
                                        @lang('Canceled')
                                    @endif
                                </span>
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Established Milestone')</span>
                            <span>{{ showAmount($created) }} {{ $general->cur_text }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Paid Milestone')</span>
                            <span>{{ showAmount($funded) }} {{ $general->cur_text }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="fw-bold">@lang('Unpaid Milestone')</span>
                            <span>{{ showAmount($unfunded) }} {{ $general->cur_text }}</span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between {{ $escrow->status == 3 ? '' : 'border-0' }}">
                            <span class="fw-bold">@lang('Remaining Amount')</span>
                            <span>{{ showAmount($rest_amount) }} {{ $general->cur_text }}</span>
                        </li>

                        @if ($escrow->status == 3)
                            <li class="list-group-item d-flex justify-content-between border-0">
                                <span class="fw-bold">@lang('Disputed By') & @lang(' Reason')</span>
                                <span> {{ __($escrow->disputer->username) }} | {{ __($escrow->dispute_reason) }}</span>
                            </li>
                        @endif

                    </ul>
                </div>
            </div>
        </div>

                <div class="col-md-6">
            <div class="msg-container">
                <div class="card">
                    <div class="card-header">
                        <div class="text-end">
                            <button class="btn btn--primary  btn-sm reloadButton">
                                <i class="las la-redo-alt me-0"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0 msg_history">
                        <div class="messaging p-3">
                            <div class="inbox_msg">
                                <ul class="msg-list d-flex flex-column">
                                    @if ($messages->count() > 0)
                                        @foreach ($messages as $message)
                                            @php
                                                $classText = $message->admin_id != 0 ? 'send' : 'receive';
                                            @endphp
                                            <li class="msg-list__item">
                                                <div class="msg-{{ $classText }}">
                                                    @if ($escrow->status == 3 && $message->admin_id == 0)
                                                        <p>{{ $message->sender->username ?? $message->admin->username }}
                                                        </p>
                                                    @endif
                                                    <div class="msg-{{ $classText }}__content">
                                                        <p class="msg-{{ $classText }}__text mb-0">
                                                            {{ __($message->message) }}
                                                        </p>
                                                    </div>
                                                    <ul
                                                        class="msg-{{ $classText }}__history @if ($classText == 'send') justify-content-end @endif">
                                                        <li class="msg-receive__history-item">
                                                            {{ $message->created_at->format('h:i A') }}
                                                        </li>
                                                        <li class="msg-receive__history-item">
                                                            {{ $message->created_at->diffForHumans() }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        @endforeach
                                    @else
                                        <div class="empty-message text-center ">
                                            <div class="empty-message__icon">
                                                <i class="fas fa-solid fa-comment-slash"></i>
                                            </div>
                                            <div class="empty-message__heading">
                                                @lang('No conversation started yet')
                                            </div>

                                        </div>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($escrow->status == 3)
                    <div class="msg-option">
                        <form class="message-form">
                            <div class="msg-option__content rounded-pill">
                                <div class="msg-option__group ">
                                    <input type="text" class="form-control msg-option__input" name="message" autocomplete="off"
                                        placeholder="@lang('Send Message')">
                                    <button type="submit" class=" btn btn--primary  rounded-pill">
                                        <i class="lab la-telegram-plane"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <div id="addModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title"> @lang('Action of Diputed Escrow')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <form action="{{ route('admin.escrow.dispute.action') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="escrow_id" value="{{ $escrow->id }}">

                        <div class="form-group">
                            <label class="fw-bold"> @lang('Funded Amount')</label>

                            <div class="input-group">
                                <input type="number" class="form-control funded-amo" name="funded_amount" value="{{ getAmount($funded) }}" step="any" readonly>

                                <span class="input-group-text">{{ __(gs('cur_text')) }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="fw-bold"> @lang('Amount return to seller')</label>

                            <div class="input-group ">
                                <input type="number" step="any" name="seller_amount" class="form-control range-calc" required>

                                <span class="input-group-text">{{ __(gs('cur_text')) }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="fw-bold"> @lang('Amount return to Buyer')</label>

                            <div class="input-group ">
                                <input type="number" step="any" name="buyer_amount" class="form-control range-calc" required>

                                <span class="input-group-text">{{ __(gs('cur_text')) }}</span>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class=" fw-bold">@lang('Charge')</label>
                            <div class="input-group ">
                                <input type="text" class="form-control charge" readonly>

                                <span class="input-group-text">
                                    {{ __(gs('cur_text')) }}
                                </span>

                            </div>
                        </div>


                        <div class="form-group">
                            <label for="fw-bold">@lang('Status')</label>
                            <select name="status" class="form-control">
                                <option value="1">@lang('Dispatched / Completed')</option>
                                <option value="4">@lang('Canceled')</option>
                            </select>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    @if ($escrow->status == 3)
        <button type="button" class="btn btn-sm btn--primary addBtn" data-id="{{ $escrow->id }}">
            @lang('Take Action')
        </button>
    @endif
@endpush


@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/chat.css') }}">
@endpush

@push('style')
    <style>
        .msg-option__input:focus {
            box-shadow: none;
        }
    </style>
@endpush


@push('script')
    <script>
        (function($) {
            "use strict";

            $('.addBtn').on('click', function() {
                var modal = $('#addModal');
                modal.modal('show');
            });


            $(".msg_history").animate({
                scrollTop: $('.msg_history').prop("scrollHeight")
            }, 1);


            $('.message-form').on("submit", function(e) {
                e.preventDefault();
                $(this).find('button[type=submit]').removeAttr('disabled');
                var url = "{{ route('admin.escrow.message.reply') }}";

                var data = {
                    _token: "{{ csrf_token() }}",
                    conversation_id: "{{ $conversation->id }}",
                    message: $(this).find('[name=message]').val()
                }

                $.post(url, data, function(response) {
                    if (response['error']) {
                        $.each(response['error'], function(i, v) {
                            notify('error', v);
                        });
                        return true;
                    }

                    var html = `
                            <li class="msg-list__item">
                                <div class="msg-send">
                                    <div class="msg-send__content">
                                        <p class="msg-send__text mb-0">
                                            ${response['message']}
                                        </p>
                                    </div>
                                    <ul class="msg-send__history  justify-content-end ">
                                        <li class="msg-receive__history-item">${response['created_time']}</li>
                                        <li class="msg-receive__history-item">${response['created_diff']}</li>
                                    </ul>
                                </div>
                            </li>
                    `;

                    $('.msg-list').append(html);
                    $(".msg_history").animate({
                        scrollTop: $('.msg_history').prop("scrollHeight")
                    }, 1);
                });
                $(this).find('[name=message]').val('')

            });

            $('.reloadButton').on("click", function() {
                var url = "{{ route('admin.escrow.message.fetch') }}";
                var data = {
                    conversation_id: "{{ $conversation->id }}"
                }
                $.get(url, data, function(response) {
                    if (response['error']) {
                        $.each(response['error'], function(i, v) {
                            notify('error', v);
                        });
                        return true;
                    }
                    $('.msg-list').html(response);
                    $(".msg_history").animate({
                        scrollTop: $('.msg_history').prop("scrollHeight")
                    }, 1);

                });

            });



            $('.range-calc').on('input', function() {
                var buyerAmo = $('[name=buyer_amount]').val();
                if (!buyerAmo) {
                    buyerAmo = 0;
                }
                var sellerAmo = $('[name=seller_amount]').val();

                if (!sellerAmo) {
                    sellerAmo = 0;
                }
                chargeCalculator(buyerAmo, sellerAmo)
            });

            function chargeCalculator(buyerAmo, sellerAmo) {
                var fundedAmo = $('.funded-amo').val();
                var charge = fundedAmo - (parseFloat(buyerAmo) + parseFloat(sellerAmo));
                if (charge < 0) {
                    notify('error', 'You couldn\'t transact greater than funded amount');
                    return false;
                }
                $('.charge').val(charge);
            }

        })(jQuery);
    </script>
@endpush
