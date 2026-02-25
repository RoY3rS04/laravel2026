<x-layout>
    <form action="/register" method="POST">
        @csrf
        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4 mx-auto">
            <legend class="fieldset-legend">Register</legend>

            <label class="label" for="name">Name</label>
            <input type="text" id="name" required name="name" class="input" placeholder="Name" />

            <label class="label" for="email">Email</label>
            <input type="email" id="email" required name="email" class="input" placeholder="Your Email" />

            <label class="label" for="password">Password</label>
            <input type="password" id="password" required name="password" class="input" placeholder="Password" />

            <button data-test="register-button" class="btn btn-neutral mt-4">Register</button>
        </fieldset>
    </form>
</x-layout>
