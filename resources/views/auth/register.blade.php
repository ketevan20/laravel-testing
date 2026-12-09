<x-layout>
    <form action="/register" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border mt-6 p-4 mx-auto">
            <legend class="fieldset-legend">Register</legend>

            <label class="label">Name</label>
            <input name="name" type="text" class="input" placeholder="Name" required />
            <x-forms.error name='name'/>

            <label class="label">Email</label>
            <input name="email" type="email" class="input" placeholder="Email" required />
            <x-forms.error name='email'/>

            <label class="label">Password</label>
            <input name="password" type="password" class="input" placeholder="Password" required />
            <x-forms.error name='password'/>

            <button class="btn btn-neutral mt-4" data-test='register-button'>Register</button>
        </fieldset>
    </form>
</x-layout>