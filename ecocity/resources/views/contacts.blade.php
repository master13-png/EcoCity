<x-field name="name" label="Имя и фамилия" :value="$user->name ?? ''"/>
<x-field name="phone" type="tel" label="Телефон" :value="telephone($user->phone ?? '')"/>
<x-field name="email" type="email" label="Электронная почта" :value="$user->email ?? ''"/>
