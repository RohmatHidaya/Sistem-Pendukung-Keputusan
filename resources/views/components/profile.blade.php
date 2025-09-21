{{-- logout modal --}}
<x-sbmodal id="logoutModal">
    <x-slot name="header">Ready to Leave?</x-slot>

    Select "Logout" below if you are ready to end your
    current session.

    <x-slot name="footer">
        <x-secondary-button data-dismiss="modal">Cencel</x-secondary-button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-primary-button>Logout</x-primary-button>
        </form>
    </x-slot>
</x-sbmodal>

<li class="nav-item dropdown no-arrow">
    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">
        <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
    </a>
    <!-- Dropdown - User Information -->
    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="{{ route('profile.edit') }}">
            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
            Profile
        </a>

        <div class="dropdown-divider"></div>

        <a class="dropdown-item" href="" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
            Logout
        </a>
    </div>
</li>
