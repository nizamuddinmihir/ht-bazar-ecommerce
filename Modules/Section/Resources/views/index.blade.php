@extends('backend.partials.master')
@section('title')
{{ ___('menus.section') }}
@endsection
@section('maincontent')


<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{___('label.dashboard')}}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('section.index') }}" class="breadcrumb-link">{{ ___('menus.sections') }} / {{ ___('label.list') }}</a></li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.sections') }}</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-sm">
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id')}}</th>
                            <th>{{ ___('label.type') }}</th>
                            <th>{{ ___('label.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(Modules\Section\Enums\Type::cases() as $case )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ ___("label.{$case->name}") }}</td>
                            <td>
                                <div class="d-inline-flex gap-3 align-items-center">
                                    @if(hasPermission('section_update') )
                                    <a href="{{ route('section.edit',$case->value) }}" title="{{ ___('label.edit') }}" class="action-badge badge-success"><i class="fa fa-edit" aria-hidden="true"></i> </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection()
