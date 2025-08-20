@extends('backend.settings.index')

@section('title', ___('menus.notification_channel_settings'))

@section('settingsContent')

<div class="card">
    <div class="card-body">

        <div class="form-input-header">
            <h4 class="title-site"> {{ ___('menus.channel_settings') }} </h4>
        </div>

        <form action="{{ route('settings.notification-channels.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ ___('label.event') }}</th>
                                <th>{{ ___('label.sms') }}</th>
                                <th>{{ ___('label.whatsapp') }}</th>
                                <th>{{ ___('label.email') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                            @php $setting = $settings[$event->value] ?? null; @endphp
                            <tr>
                                <td>{{ ucwords(str_replace('_', ' ', $event->value)) }}</td>
                                @foreach (['sms', 'whatsapp', 'email'] as $channel)
                                <td>
                                    <input type="checkbox" name="settings[{{ $event->value }}][{{ $channel }}]" value="1" @checked(optional($setting)->$channel) @disabled(!hasPermission('notification_channel_setting_update'))>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(hasPermission('notification_channel_setting_update'))
                <div class="form-group col-md-12 j-create-btns">
                    <div class="drp-btns">
                        <button type="submit" class="j-td-btn"> <i class="fa-solid fa-floppy-disk"></i> {{ ___('label.save') }} </button>
                    </div>
                </div>
                @endif
            </div>
        </form>

    </div>
</div>

@endsection
