<div class="card">
    <div class="card-header">
        <h4 class="card-title">Latest Customers</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-responsive-sm">
                <thead class="bg">
                    <tr>
                        <th>{{ ___('label.id') }}</th>
                        <th>{{ ___('label.name') }}</th>
                        <th>{{ ___('label.email') }}</th>
                        <th>{{ ___('label.role') }}</th>
                        <th>{{ ___('label.status') }}</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($customers as $customer)
                    <tr id="row_{{ $customer->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img loading="lazy" src="{{ getImage($customer->image, 'original') }}" alt="user" class="rounded" width="40" height="40">
                             {{ $customer->name }}
                        </td>
                        <td> {{ $customer->email }}</td>
                        <td> {{ $customer->role->name }}</td>
                        <td>{!! $customer->my_status !!}</td>
                    </tr>
                    @empty
                    <x-no-data-found :colspan="9" />
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>