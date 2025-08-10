<ul class="list-group" style="padding-left: 20px;">
    @foreach($users as $user)
        <li class="list-group-item">
            <div class="row">
                <div class="col-md-3">
                    <strong>{{ $user->user_full_name }}</strong> ({{ $user->designation->name ?? '' }})
                </div>
                <div class="col-md-3">
                    <strong>@lang('essentials::lang.total_sales'):</strong> {{ @num_format($user->hierarchical_sales) }}
                </div>
                <div class="col-md-3">
                    <strong>@lang('essentials::lang.targets'):</strong>
                    @forelse($user->sales_targets as $target)
                        <span>@format_currency($target->target_start) - @format_currency($target->target_end)</span><br>
                    @empty
                        N/A
                    @endforelse
                </div>
                <div class="col-md-3">
                     <strong>@lang('essentials::lang.commission_percent'):</strong>
                     @forelse($user->sales_targets as $target)
                        <span>{{ @num_format($target->commission_percent) }}%</span><br>
                    @empty
                        N/A
                    @endforelse
                </div>
            </div>

            @if(!empty($user->children))
                @include('essentials::dashboard.partials.user_tree', ['users' => $user->children])
            @endif
        </li>
    @endforeach
</ul>
