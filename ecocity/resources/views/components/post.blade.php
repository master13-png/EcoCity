@props(['to','reason'=>false,'password'=>false])
<form action="{{ $to }}" method="post" class="row">
    @csrf
    @if($reason)
        <x-field name="reason" label="Причина"/>
    @endif
    @if($password)
        <x-field name="password" label="Текущий пароль" type="password"/>
    @endif
    <button>{{ $slot }}</button>
</form>
