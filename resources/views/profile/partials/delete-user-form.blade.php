<section>
    <div class="mb-4">
        <div class="kicker text-danger">Danger Zone</div>
        <h2 class="h4 mb-1">Delete Account</h2>
        <p class="text-muted mb-0">Deleting your account permanently removes your profile access.</p>
    </div>

    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
        Delete Account
    </button>

    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content card-vintage">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h3 class="modal-title h5">Confirm Account Deletion</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-muted">Enter your password to permanently delete your account.</p>
                    <label for="delete_password" class="form-label">Password</label>
                    <input id="delete_password" name="password" type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" placeholder="Password">
                    @if($errors->userDeletion->has('password'))<div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>@endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-vintage" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger">Delete Account</button>
                </div>
            </form>
        </div>
    </div>
</section>
