@extends($layout)
@section('content')

<x-global::layout.page-header>Employee Registration</x-global::layout.page-header>

<div class="regcontent">
    @if ($registrationError !== '')
        <div class="alert alert-error">{{ $registrationError }}</div>
    @endif

    <form action="{{ BASE_URL }}/auth/login/register" method="post" class="stdform">
        @csrf
        <div>
            <x-global::forms.label for="firstname">First name</x-global::forms.label>
            <x-global::forms.text-input name="firstname" id="firstname" value="{{ $values['firstName'] }}" required="required" />
        </div>
        <div>
            <x-global::forms.label for="lastname">Last name</x-global::forms.label>
            <x-global::forms.text-input name="lastname" id="lastname" value="{{ $values['lastName'] }}" />
        </div>
        <div>
            <x-global::forms.label for="email">Email</x-global::forms.label>
            <x-global::forms.text-input type="email" name="email" id="email" value="{{ $values['email'] }}" required="required" autocomplete="email" />
        </div>
        <div>
            <x-global::forms.label for="password">Password</x-global::forms.label>
            <x-global::forms.text-input type="password" name="password" id="password" required="required" minlength="8" autocomplete="new-password" />
        </div>
        <div>
            <x-global::forms.label for="password_confirmation">Confirm password</x-global::forms.label>
            <x-global::forms.text-input type="password" name="password_confirmation" id="password_confirmation" required="required" minlength="8" autocomplete="new-password" />
        </div>
        <div>
            <x-global::forms.button tag="input" inputType="submit" contentRole="primary" labelText="Create employee account" />
        </div>
    </form>

    <p><a href="{{ BASE_URL }}/auth/login">Already have an account? Log in</a></p>
</div>

@endsection
