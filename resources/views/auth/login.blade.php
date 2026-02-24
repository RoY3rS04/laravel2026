<x-layout>
    <form action="/login" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Log In</legend>

            <label class="label" for="email">Email</label>
            <input type="email" id="email" required name="email" class="input" placeholder="Your Email" />
            <x-forms.error name="email"></x-forms.error>

            <label class="label" for="password">Password</label>
            <input type="password" id="password" required name="password" class="input" placeholder="Password" />
            <x-forms.error name="password"></x-forms.error>

            <button class="btn btn-neutral mt-4">Log In</button>
        </fieldset>
    </form>
</x-layout>
