<div class="m-1">

    <div class="form-input-header">
        <h4 class="title-site pb-3 mb-3"> {{ ___('menus.Customer Inquiry') }} </h4>
    </div>

    <div>

        <ul class="j-eml-list">
            <li>
                <h6 class="heading-6">Name</h6>
                <span>{{$inquiry->name}}</span>
            </li>
            <li>
                <h6 class="heading-6">Email</h6>
                <span>{{$inquiry->email}}</span>
            </li>
            <li>
                <h6 class="heading-6">Phone</h6>
                <span>{{$inquiry->phone_number}}</span>
            </li>
            <li>
                <h6 class="heading-6">Date</h6>
                <span>{{ dateFormat($inquiry->created_at) }}</span>

            </li>
            <li>
                <h6 class="heading-6">Message</h6>
                <span>{{$inquiry->message}}</span>
            </li>

            <li>
                <h6 class="heading-6">{{ ___('label.status') }}</h6>
                <span>{!! $inquiry->status_badge !!}</span>
            </li>
        </ul>
        
    </div>

</div>
