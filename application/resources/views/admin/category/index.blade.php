@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two custom-data-table">
                        <thead>
                            <tr>
                                <th>@lang('SL')</th>
                                <th>@lang('Name')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $key=>$item)
                            <tr>
                                <td> {{__(++$key)}} </td>
                                <td> {{__($item->name)}} </td>
                                <td>
                                    @php echo $item->statusBadge; @endphp
                                </td>
                                <td>



                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <div class="form-group mb-0">
                                            <label class="switch m-0"  title="@lang('Change Status')">
                                                <input type="checkbox" class="toggle-switch confirmationBtn" data-action="{{ route('admin.category.status',$item->id) }}"
                                                data-question="@lang('Are you sure to change category status from this system?')" @checked($item->status)>
                                                <span class="slider round"></span>
                                            </label>
                                        </div>

                                        <button title="@lang('Edit')" type="button" class="btn btn-sm editBtn" data-name="{{$item->name}}" data-icon="{{$item->icon}}" data-description="{{$item->description}}" data-action="{{ route('admin.category.store', $item->id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="text-muted text-center" colspan="100%">{{__($emptyMessage) }}</td>
                            </tr>

                            @endforelse
                        </tbody>
                    </table><!-- table end -->
                </div>
            </div>
        </div><!-- card end -->
    </div>
</div>

{{-- Add METHOD MODAL --}}
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header justify-content-between">
                <h5 class="modal-title"> @lang('Category')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <form method="POST" id="categoryForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label> @lang('Name')</label>
                        <input type="text" class="form-control name" name="name" value="{{old('name')}}" required>
                    </div>

                    <div class="form-group">
                        <label> @lang('Short Description')</label>
                        <input type="text" class="form-control name" name="description" value="{{old('description')}}" required>
                    </div>


                    <div class="form-group">
                        <label for="social_icon" class="required">@lang('Select Icon')</label>
                        <div class="input-group iconpicker-container">
                            <input type="text" class="form-control iconPicker icon iconpicker-element iconpicker-input" autocomplete="off" name="icon" required="" id="social_icon">
                            <span class="input-group-text  input-group-addon" data-icon="las la-home" role="iconpicker"><i class=""></i></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn--sm btn--primary w-100">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-confirmation-modal></x-confirmation-modal>

@endsection

@push('breadcrumb-plugins')
<button type="button" class="btn btn-sm btn--primary addBtn" data-action="{{ route('admin.category.store', ['id' => 0]) }}"><i class="las la-plus"></i>@lang('Add New')</button>

@endpush

@push('style-lib')
<link href="{{ asset('assets/admin/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
@endpush
@push('script-lib')
<script src="{{ asset('assets/admin/js/fontawesome-iconpicker.js') }}"></script>
@endpush

@push('script')

<script>
    (function ($) {
        "use strict";

        $('.editBtn').on('click', function () {
            var modal = $('#addModal');
            modal.find('form').attr('action', $(this).data('action'));
            modal.find('input[name=id]').val($(this).data('id'))
            modal.find('input[name=name]').val($(this).data('name'))
            modal.find('input[name=description]').val($(this).data('description'))
            modal.find('input[name=icon]').val($(this).data('icon'));
            modal.find('.input-group-text.input-group-addon').html($(this).data('icon'));
            modal.modal('show');
        });
        $('.addBtn').on('click', function () {
            var modal = $('#addModal');
            $('#categoryForm')[0].reset();
            modal.find('form').attr('action', $(this).data('action'));
            modal.find('.input-group-text.input-group-addon').html('');
            modal.modal('show');
        });

        $('.iconPicker').iconpicker().on('iconpickerSelected', function (e) {
            $(this).closest('.form-group').find('.iconpicker-input').val(`<i class="${e.iconpickerValue}"></i>`);
        });

    })(jQuery);

</script>

@endpush
