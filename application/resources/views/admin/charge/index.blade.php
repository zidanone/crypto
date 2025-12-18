@extends('admin.layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-6 col-md-12 mb-30">
        <div class="card br--solid radius--base bg--white mb-4">
            <div class="card-body px-4">
                <form action="{{route('admin.generalCharge')}}" method="post">
                    @csrf
                    <div class="row gy-4">
                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Fixed Charge')</label>
                                <div class="input-group">
                                    <span class="input-group-text bg--primary text--white">
                                        {{ __($general->cur_sym) }}</span>
                                    <input type="number" class="form-control" name="generalFixed" value="{{getAmount($general->fixed_charge)}}" min="0" step="any" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Percent Charge') <span>(%)</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="generalPercent" value="{{getAmount($general->percent_charge)}}" min="0" max="100" step="any" required />
                                    <span class="input-group-text bg--primary text--white">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn--primary btn-global ">@lang('Update')</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card br--solid radius--base bg--white mb-4">
            <div class="card-body px-4">
                <form action="{{route('admin.escrowCharge')}}" method="post">
                    @csrf
                    <div class="row gy-4">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="charge">@lang('Minimum') <span class="text-danger">@lang('(If the amount falls within any range)')</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg--primary text--white">{{ __($general->cur_sym) }}</span>
                                    <input type="number" class="form-control" name="minimum" value="{{getAmount($escrowCharge->minimum)}}" min="0" step="any" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="charge">@lang('Maximum')  <span class="text-danger">@lang(' (If the amount falls within any range)')</span> </label>
                                <div class="input-group">
                                    <span class="input-group-text bg--primary text--white">{{ __($general->cur_sym) }}</span>
                                    <input type="number" cname="maximum" class="form-control" value="{{getAmount($escrowCharge->maximum)}}" min="0" step="any" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label>@lang('Fixed Charge')</label>
                                <div class="input-group">
                                    <span class="input-group-text bg--primary text--white">{{ __($general->cur_sym) }}</span>
                                    <input type="number" class="form-control" name="fixed" value="{{getAmount($escrowCharge->fixed_charge)}}" min="0" step="any" required />
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label>@lang('Percent Charge') <span>(%)</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="percent" value="{{getAmount($escrowCharge->percent_charge)}}" min="0" max="100" step="any" required />
                                    <span class="input-group-text bg--primary text--white">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn--primary">@lang('Update')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('style')
<style>
span.input-group-text.currency {
    padding: 7px 0.75rem;
    border-radius: 0.25rem 0 0 0.25rem;
}
</style>


@endpush
