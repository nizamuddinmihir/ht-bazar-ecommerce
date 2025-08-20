<div>

    <h5 class="modal-title">{{ ___('label.add_new_customer') }}</h5>

    <form action="{{ route('customer.store') }}" method="post" enctype="multipart/form-data" onsubmit="submitForm(event)" @if(request('reload')) data-redirect-url="{{ url()->previous() ?? route('customer.index') }}" @endif>
        @csrf

        <div class="form-row">

            <x-form.input col="col-md-6" name="name" :required="true" />

            <x-form.input-file col="col-md-6" name="image" accept="image/*" />

            <x-form.input col="col-md-6" name="email" type="email" :required="true" />

            <x-form.input col="col-md-6" name="phone" type="tel" />

            <x-form.input col="col-md-6" name="password" type="password" :required="true" />

            @php $selectedRole = $roles->firstWhere('slug', request('role-slug', \App\Enums\FixedRole::Customer->value)); @endphp

            <x-form.select col="col-md-6" name="role" :data="$roles->pluck('name','id')->toArray()" :required="true" :selected="$selectedRole?->id" />

            <x-form.textarea col="col-md-6" name="address" />

            <x-form.select-status col="col-md-6" name="status" :required="true" />
        </div>

        <x-form.buttons :cancel="false" />
    </form>
</div>
