<div class="card mb-0">
    <div class="card-header">
        <h4 class="card-title">{{ $title }}</h4>
    </div>

    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <ul>
                @php
                    $total = count($statistics);
                    $take = $total > 7 ? 6 : 7;
                    $rest = $total - $take;
                    $slicedStatistics = array_slice($statistics, 0, $take, true); // Take first $take items

                @endphp

                @foreach ($slicedStatistics as $key => $value)
                        <li>{{ucfirst($key)}}</li>
                @endforeach

                @if($rest > 0)
                    <li>+ {{$rest}} more</li>
                @endif
            </ul>

            <div class="morris-donut-charts w-{50%}" data-stat='@json($statistics)' data-type=""></div>
        </div>
    </div>
</div>
