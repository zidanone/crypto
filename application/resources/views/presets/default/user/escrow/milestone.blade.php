@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="dashboard-container-wrap">
        <div class="dashboard-body">
            <div class="container-fluid">
                @include($activeTemplate . 'partials.user.dashboard_header')
            </div>

            <div class="row mx-0">
                <div class="col-lg-12">
                    <div class="tbl-wrap">
                        @if ($escrow->buyer_id == auth()->user()->id && $escrow->status == 2)
                            <button type="button" class="btn btn--base btn--sm mb-4 add" data-bs-toggle="modal"
                                data-bs-target="#milestoneCreateModal">
                                <i class="fa-solid fa-plus"></i> @lang('Create Milestone')
                            </button>
                        @endif
                        <table class="table table--responsive--lg">
                            <thead>
                                <tr>
                                    <th>@lang('SL')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Short Note')</th>
                                    <th>@lang('Payment Status')</th>
                                    <th>@lang('Payment Type')</th>
                                    <th>@lang('Date')</th>
                                    @if ($escrow->buyer_id == auth()->user()->id)
                                        <th>@lang('Action')</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($milestones as $loop => $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ __($general->cur_sym) }}{{ showAmount($item->amount) }} </td>
                                        <td>{{ __($item->details) }}</td>
                                        <td>
                                            @php echo $item->paymentStatusData; @endphp
                                        </td>
                                        <td>
                                            @php echo $item->paymentTypeStatus; @endphp
                                        </td>

                                        <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                        @if ($escrow->buyer_id == auth()->user()->id)
                                            <td>
                                                @if ($item->payment_type == 1 && $item->payment_status == 1)
                                                <span class="badge badge--success">@lang('Paid')</span>

                                                @elseif($item->payment_type == 2)
                                                    @if ($item->deposit?->status == 1)
                                                        <span class="badge badge--success">@lang('Paid')</span>
                                                    @elseif($item->deposit?->status == 2)
                                                        <span class="badge badge--warning">@lang('Processing')</span>
                                                    @else
                                                        <span class="badge badge--danger">@lang('Canceled')</span>
                                                    @endif
                                                @else
                                                    <button type="button" class="btn btn--base btn--sm paynow" data-bs-toggle="modal" data-bs-target="#paynow" data-action="{{ route('user.deposit.paynow', $item->id) }}">
                                                        @lang('Pay')
                                                    </button>
                                                @endif
                                        @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center text--white" colspan="100%">
                                            {{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($milestones->hasPages())
                    <div>
                        {{ paginateLinks($milestones) }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- create milestone Modal -->
    <div class="modal fade modal--base" id="milestoneCreateModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">@lang('Create Milestone')</h1>
                    <button type="button" class="btn--close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="escrow_id" value="{{ $escrow->id }}">

                        <div class="form-group mb-3">
                            <label for="rest_amount" class="form-label">@lang('Rest Amount')</label>
                            <input type="text" class="form--control" id="rest_amount" value="{{ showAmount($rest_amount) }} {{ __($general->cur_text) }}" readonly>
                        </div>
                        <div class="form-group mb-3">
                            <label for="amount" class="form-label required">@lang('Amount')</label>
                            <input type="number" step="any" class="form--control" name="amount" id="amount" placeholder="@lang('Enter amount')" min="0" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="short_note" class="form-label" required>@lang('Short Note')</label>
                            <input type="text" class="form--control" name="note" id="short_note" placeholder="@lang('Enter note')">
                        </div>

                        <button type="submit" class="btn btn--base btn--sm w-100">@lang('Create Milestone')</button>
                    </div>
                </form>

            </div>
        </div>
    </div>




    {{-- payment modal --}}
    <!-- Modal -->
    <div class="modal fade modal--base" id="paynow" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content ">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title fs-5 text-warning" id="exampleModalLabel">@lang('Pay Milestone')</h5>
                    <button type="button" class="btn--close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="post" id="milestoneForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="type" class="mb-3">@lang('Payment System')</label>
                            <select class="form-select form--control " name="payment" required>
                                <option value="1">@lang('Wallet - '){{ $general->cur_sym }}{{ showAmount(auth()->user()->balance) }}</option>
                                <option value="2">@lang('Direct Payment')</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn--base btn--sm w-100">@lang('Pay Now')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.add').on('click', function() {
                var modal = $('#milestoneCreateModal');
                modal.find('show');
            });


            $('.paynow').on('click', function() {
                var modal = $('#paynow');
                let action = $(this).data('action');
                $('#milestoneForm')[0].reset();
                $('#milestoneForm').attr('action', action);
                modal.modal('show');
            })
        })(jQuery);
    </script>
@endpush
