@props(['name','label','type'=>'text','value'=>'','optional'=>false,'options'=>[]])
@php($current = old($name,$value))
<label>
    {{ $label }}
    @if($type === 'textarea')
        <textarea name="{{ $name }}" rows="5" @required(!$optional)
                  aria-describedby="err-{{ $name }}">{{ $current }}</textarea>
    @elseif($options)
        <select name="{{ $name }}" @required(!$optional) aria-describedby="err-{{ $name }}">
            <option value="">Выберите</option>
            @foreach($options as $id => $item)
                <option value="{{ $id }}" @selected($current == $id)>{{ $item }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" name="{{ $name }}" @required(!$optional)
               aria-describedby="err-{{ $name }}"
               value="{{ $type === 'password' ? '' : $current }}">
    @endif
    <small id="err-{{ $name }}">@error($name) {{ $message }} @enderror</small>
</label>
