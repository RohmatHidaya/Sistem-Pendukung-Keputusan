<div>
    <header>
        <x-heading>Update Password</x-heading>
        <p>Ensure your account is using a long, random password to stay secure.</p>
    </header>
    <form method="POST" action="{{ route('password.update') }}" class="user col-md-5 p-0">
        @csrf
        @method('put')

        <x-input-label value="Current Password" class="mb-0 ml-4"></x-input-label>
        <x-text-input type="password" name="current_password" class="form-control form-control-user"
            placeholder="Enter Current Password..." required></x-text-input>
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />

        <x-input-label value="New Password" class="mb-0 ml-4 mt-2"></x-input-label>
        <x-text-input type="password" name="password" class="form-control form-control-user"
            placeholder="Enter New password..." required></x-text-input>
        <x-input-error :messages="$errors->updatePassword->get('password')" />

        <x-input-label value="Confirm Password" class="mb-0 ml-4 mt-2"></x-input-label>
        <x-text-input type="password" name="password_confirmation" class="form-control form-control-user"
            placeholder="Enter Confirmation password..." required></x-text-input>
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />

        <button class="btn btn-success btn-user btn-block mt-4 col-md-4">
            Save
        </button>
    </form>
    <hr>
</div>
