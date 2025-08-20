<div class="fixed-banner fixed-banner--bottom-left" id="policy-declaration">
    <div class="fixed-banner__content">
        {!! customSection(\Modules\Section\Enums\Type::HOME_PAGE_NOTICE, 'policy_declaration_content') !!}
    </div>

    <div class="fixed-banner__actions" data-action-url="{{ route('user.acceptPolicies') }}">
        <button class="btn btn-outline-danger btn-sm" data-police-accept="0">Decline</button>
        <button class="btn btn-success btn-sm" data-police-accept="1">Accept</button>
    </div>

</div>



@push('scripts')

<script src="{{asset('frontend/assets/js/popup-policy-declaration.js')}}"></script>

@endpush
