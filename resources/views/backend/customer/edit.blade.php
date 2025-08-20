<div>

    <h5 class="modal-title">{{ ___('label.edit_customer') }}</h5>

    <form action="{{ route('customer.update', ['id' => $customer->id]) }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" data-redirect-url="{{ url()->previous() ?? route('customer.index') }}">
        @csrf
        @method('put')

        <div class="form-row">

            <x-form.input col="col-md-6" name="name" :required="true" value="{{ $customer->name }}" />

            <x-form.input-file col="col-md-6" name="image" accept="image/*" url="{{ getImage($customer->image) }}" />

            <x-form.input col="col-md-6" name="email" type="email" :required="true" value="{{ $customer->email }}" />

            <x-form.input col="col-md-6" name="phone" type="tel" value="{{ $customer->phone }}" />

            <x-form.input col="col-md-6" name="password" type="password" />

            <x-form.select col="col-md-6" name="role" :data="$roles->pluck('name','id')->toArray()" :required="true" :selected="$customer->role_id" />

            <x-form.textarea col="col-md-6" name="address" value="{{ $customer->address }}" />

            @php $statues = array_map(fn ($name) => ___("label.{$name}") , array_column(\App\Enums\UserStatus::cases(), 'name', 'value')); @endphp

            <x-form.select col="col-md-6" name="status" :data="$statues" :required="true" :selected="$customer->status->value" />
        </div>

        <x-form.buttons submit="{{ ___('label.update') }}" :cancel="false" />
    </form>
</div>
