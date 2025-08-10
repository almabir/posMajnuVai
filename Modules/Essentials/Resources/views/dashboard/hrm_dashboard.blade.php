@extends('layouts.app')
@section('title', __('essentials::lang.hrm'))
@section('styles')
<style>
    .org-tree ul {
        position: relative;
        padding: 1em 0;
        white-space: nowrap;
        margin: 0 auto;
        text-align: center;
    }
    .org-tree ul::after {
        content: '';
        display: table;
        clear: both;
    }
    .org-tree li {
        display: inline-block;
        vertical-align: top;
        text-align: center;
        list-style-type: none;
        position: relative;
        padding: 1em .5em 0 .5em;
        margin: 0 .5em;
    }
    .org-tree li::before, .org-tree li::after {
        content: '';
        position: absolute;
        top: 0;
        right: 50%;
        border-top: 2px solid #ccc;
        width: 50%;
        height: 1em;
    }
    .org-tree li::after {
        right: auto;
        left: 50%;
        border-left: 2px solid #ccc;
    }
    .org-tree li:only-child::after, .org-tree li:only-child::before {
        display: none;
    }
    .org-tree li:only-child {
        padding-top: 0;
    }
    .org-tree li:first-child::before, .org-tree li:last-child::after {
        border: 0 none;
    }
    .org-tree li:last-child::before {
        border-right: 2px solid #ccc;
        border-radius: 0 5px 0 0;
    }
    .org-tree li:first-child::after {
        border-radius: 5px 0 0 0;
    }
    .org-tree ul ul::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        border-left: 2px solid #ccc;
        width: 0;
        height: 1em;
    }
    .org-tree li div {
        border: 1px solid #ccc;
        padding: 1em;
        text-decoration: none;
        color: #666;
        display: inline-block;
        border-radius: 5px;
        min-width: 220px;
        background-color: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
    }
    .org-tree li div:hover, .org-tree li div:hover+ul li div {
        background: #e8f4ff;
        color: #000;
        border: 1px solid #94a0b4;
    }
    .org-tree li div:hover+ul li::after, .org-tree li div:hover+ul li::before, .org-tree li div:hover+ul::before, .org-tree li div:hover+ul ul::before {
        border-color:  #94a0b4;
    }
</style>
@endsection
@section('content')
@include('essentials::layouts.nav_hrm')
<!-- Main content -->
<section class="content">
    <div class="row row-custom">
        <div class="col-md-4 col-sm-6 col-xs-12 col-custom">
            <div class="box box-solid">
                <div class="box-header with-border">
                    <i class="fas fa-sign-out-alt"></i>
                    <h3 class="box-title">@lang('essentials::lang.my_leaves')</h3>
                </div>
                <div class="box-body p-10">
                    <table class="table no-margin">
                        <thead>
                            @forelse($users_leaves as $user_leave)
                                <tr>
                                    <td>
                                        {{@format_date($user_leave->start_date)}}
                                        - {{@format_date($user_leave->end_date)}}
                                    </td>
                                    <td>
                                        {{$user_leave->leave_type->leave_type}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        @lang('lang_v1.no_data')
                                    </td>
                                </tr>
                            @endforelse
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12 col-custom">
            <div class="box box-solid">
                <div class="box-header with-border">
                    <i class="fas fa-bullseye"></i>
                    <h3 class="box-title">@lang('essentials::lang.my_sales_targets')</h3>
                </div>
                <div class="box-body p-10">
                    <table class="table no-margin">
                        <thead>
                            <tr>
                                <td>
                                    <strong>@lang('essentials::lang.target_achieved_last_month'):
                                    </strong>
                                    <h4 class="text-success">@format_currency($target_achieved_last_month)</h4>
                                </td>
                                <td>
                                    <strong>@lang('essentials::lang.target_achieved_this_month'):
                                    </strong>
                                    <h4 class="text-success">@format_currency($target_achieved_this_month)</h4>
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    @lang('essentials::lang.targets')
                                </th>
                                <th>
                                    @lang('essentials::lang.commission_percent')
                                </th>
                            </tr>
                            @forelse($sales_targets as $target)
                                <tr>
                                    <td>
                                        @format_currency($target->target_start)
                                        - @format_currency($target->target_end)
                                    </td>
                                    <td>
                                        {{number_format($target->commission_percent, 2)}}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        @lang('lang_v1.no_data')
                                    </td>
                                </tr>
                            @endforelse
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        @include('essentials::dashboard.birthdays')
        @if(!$is_admin)
            @include('essentials::dashboard.holidays')
        @endif
        <div class="col-md-4 col-sm-6 col-xs-12 text-center">
            <a href="{{action([\Modules\Essentials\Http\Controllers\PayrollController::class, 'getMyPayrolls'])}}"
                class="btn btn-lg btn-success">
                <i class="fas fa-coins"></i>
                @lang('essentials::lang.my_payrolls')
            </a>
        </div>
    </div>
    @if($is_admin)
    <hr>
    @endif
    <div class="row row-custom">
        @can('user.view')
        <div class="col-md-4 col-sm-6 col-xs-12 col-custom">
            <div class="box box-solid">
                <div class="box-body p-10">
                    <div class="info-box info-box-new-style">
                        <span class="info-box-icon bg-aqua"><i class="fas fa-users"></i></span>

                        <div class="info-box-content">
                            <span class="info-box-text">{{ __('user.users') }}</span>
                            <span class="info-box-number">{{$users->count()}}</span>
                        </div>
                        <!-- /.info-box-content -->
                    </div>
                    <table class="table no-margin">
                        <thead>
                            <tr>
                                <th>{{ __('essentials::lang.department') }}</th>
                                <th>{{ __('sale.total') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                                <tr>
                                    <td>{{$department->name}}</td>
                                    <td>@if(!empty($users_by_dept[$department->id])){{count($users_by_dept[$department->id])}} @else 0 @endif</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">@lang('lang_v1.no_data')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endcan
        @can('essentials.approve_leave')
        <div class="col-md-4 col-sm-6 col-xs-12 col-custom">
            <div class="box box-solid">
                <div class="box-header with-border">
                    <i class="fas fa-user-times"></i>
                    <h3 class="box-title">@lang('essentials::lang.leaves')</h3>
                </div>
                <div class="box-body p-10">
                    <table class="table no-margin">
                        <tr>
                            <th class="bg-light-gray" colspan="2">@lang('home.today')</th>
                        </tr>
                        @forelse($todays_leaves as $leave)
                            <tr>
                                <td>
                                    {{@format_date($leave->start_date)}}
                                    - {{@format_date($leave->end_date)}}
                                </td>
                                <td>
                                    {{$leave->leave_type->leave_type}}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">
                                    @lang('lang_v1.no_data')
                                </td>
                            </tr>
                        @endforelse
                        <tr>
                            <td colspan="2">&nbsp;</td>
                        </tr>
                        <tr>
                            <th class="bg-light-gray" colspan="2">@lang('lang_v1.upcoming')</th>
                        </tr>
                        @forelse($upcoming_leaves as $leave)
                            <tr>
                                <td>
                                    {{@format_date($leave->start_date)}}
                                    - {{@format_date($leave->end_date)}}
                                </td>
                                <td>
                                    {{$leave->leave_type->leave_type}}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">
                                    @lang('lang_v1.no_data')
                                </td>
                            </tr>
                        @endforelse
                    </table>
                </div>
            </div>
        </div>
        @endcan
        @if($is_admin)
            @include('essentials::dashboard.holidays')
        @endif
    </div>
    <div class="row row-custom">
        @if($is_admin)
            <div class="col-md-4 col-sm-6 col-xs-12 col-custom">
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <i class="fas fa-user-check"></i>
                        <h3 class="box-title">@lang('essentials::lang.todays_attendance')</h3>
                    </div>
                    <div class="box-body p-10">
                        <table class="table no-margin">
                            <thead>
                                <tr>
                                    <th>
                                        @lang('essentials::lang.employee')
                                    </th>
                                    <th>
                                        @lang('essentials::lang.clock_in')
                                    </th>
                                    <th>
                                        @lang('essentials::lang.clock_out')
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todays_attendances as $attendance)
                                    <tr>
                                        <td>{{$attendance->employee->user_full_name}}</td>
                                        <td>
                                            {{@format_datetime($attendance->clock_in_time)}}

                                            @if(!empty($attendance->clock_in_note))
                                                <br><small>{{$attendance->clock_in_note}}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!empty($attendance->clock_out_time))
                                                {{@format_datetime($attendance->clock_out_time)}}
                                            @endif

                                            @if(!empty($attendance->clock_out_note))
                                                <br><small>{{$attendance->clock_out_note}}</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">@lang('lang_v1.no_data')</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-8 col-sm-12 col-xs-12">
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <i class="fas fa-bullseye"></i>
                        <h3 class="box-title">@lang('essentials::lang.sales_targets')</h3>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>@lang('essentials::lang.employee')</th>
                                        <th>@lang('essentials::lang.designation')</th>
                                        <th>@lang('essentials::lang.total_sales')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->user_full_name }}</td>
                                            <td>{{ $user->designation->name ?? '' }}</td>
                                            <td>{{ @num_format($user->hierarchical_sales) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
     <div class="row row-custom">
        @if($is_admin)
            <div class="col-md-12">
                <div class="box box-solid">
                    <div class="box-header with-border">
                        <i class="fa fa-sitemap"></i>
                        <h3 class="box-title">@lang('essentials::lang.sales_hierarchy')</h3>
                    </div>
                    <div class="box-body">
                        @include('essentials::dashboard.partials.user_tree', ['users' => $user_tree])
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@stop
@section('javascript')
<script type="text/javascript">
    $(document).ready( function(){
        // no script needed for this page
    });
</script>
@endsection
