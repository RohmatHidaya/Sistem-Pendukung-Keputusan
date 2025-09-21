<section>
    <div>
        <hr>
        <header>
            <x-heading>Edit Profile Information</x-heading>
            <p>Update your account's profile information and email address.</p>
        </header>
        <form method="POST" action="{{ route('profile.update') }}" class="user col-md-5 p-0">
            @csrf
            @method('patch')

            <x-input-label value="Name" class="mb-0 ml-4"></x-input-label>
            <x-text-input type="text" name="name" :value="old('name', $user->name)" class="form-control form-control-user"
                placeholder="Enter New Name..."></x-text-input>
            <x-input-error :messages="$errors->get('name')" />

            <x-input-label value="Email" class="mb-0 ml-4 mt-2"></x-input-label>
            <x-text-input type="email" name="email" :value="old('email', $user->email)" class="form-control form-control-user"
                placeholder="Enter New Email..."></x-text-input>
            <x-input-error :messages="$errors->get('email')" />

            <button class="btn btn-success btn-user btn-block mt-4 col-md-4">
                Save
            </button>
        </form>
        <hr>
    </div>

</section>
