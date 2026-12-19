@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-12">

            @include('Alerts.session-alert')


            {{-- <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item">
                    <a class="nav-link btn-secondary text-white" href="javascript:void(0);"><i class="bx bx-user me-1"></i>
                        Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('account.billing') }}"><i class="bx  bx-wallet me-1"></i>
                        Subscriptions</a>
                </li>

            </ul> --}}
            <div class="card mb-4 shadow-none">
                <h5 class="card-header shadow-none bg-white border-0">Profile Details</h5>
                <!-- Account -->
                <hr class="my-0" />
                <div class="card-body">

                    <form id="formAccountSettings" method="POST" action="{{ route('account.update') }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                            @if (isset($userDetails['pfp']))
                                <img src="{{ $userDetails['pfp'] }}" alt="user-avatar" class="d-block rounded"
                                    height="100" width="100" id="uploadedAvatar" />
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->bds_username }}"
                                    alt="user-avatar" class="d-block rounded" height="100" width="100"
                                    id="uploadedAvatar" />
                            @endif

                            {{-- <div class="button-wrapper">
                                <label for="upload" class="btn btn-secondary btn-sm me-2 mb-4" tabindex="0">
                                    <span class="d-none d-sm-block">Upload {{ isset($userDetails['pfp']) ? 'new' : 'a' }}
                                        photo</span>
                                    <i class="bx bx-upload d-block d-sm-none"></i>
                                    <input type="file" id="upload" name="pfp" class="account-file-input" hidden
                                        accept="image/png, image/jpeg, image/webp" />
                                </label>
                                <p class="text-muted mb-0">Allowed JPG,WEBP, or PNG. Max size of 5MB</p>
                            </div> --}}
                        </div>

                        <div class="row mt-3">
                            <div class="mb-3 col-md-6">
                                <label for="Name" class="form-label">fullname</label>
                                <input class="form-control" type="text" id="main-name" name="name"
                                    value="{{ $userDetails['name'] }}" autofocus />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input class="form-control" type="text" id="email" name="email"
                                    value="{{ $userDetails['email'] }}" placeholder="youremail@email.com" disabled />
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="Name" class="form-label">Builderstreak tag</label>
                                <input class="form-control" type="text" id="main-name" name="bds_username"
                                    value="{{ '@' . $userDetails['bds_username'] }}" autofocus />
                                    <span> <small> username should be a combination of numbers and only the undercore (_) </small> </span>

                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label">X (formerly Twitter ) Username</label>
                                <input class="form-control" type="text" id="username" name="username"
                                    value="{{ $userDetails['x_username'] }}" placeholder="x-username will be available when you authorize your X(twitter) account " disabled />

                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="submit" class="btn btn-secondary btn-sm me-2">Save Changes</button>
                        </div>
                    </form>
                </div>
                <!-- /Account -->
            </div>
            {{-- <div class="card shadow-none">
                    <h5 class="card-header shadow-none bg-white border-0">Delete Account</h5>
                    <div class="card-body">
                        <div class="mb-3 col-12 mb-0">
                            <div class="alert alert-warning">
                                <h6 class="alert-heading mb-1">Are you sure you want to delete your account?</h6>
                                <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                            </div>
                        </div>
                        <form id="formAccountDeactivation" onsubmit="return false">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="accountActivation"
                                    id="accountActivation" />
                                <label class="form-check-label" for="accountActivation">I confirm my account
                                    deactivation</label>
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm deactivate-accoun">Deactivate Account</button>
                        </form>
                    </div>
                </div> --}}
        </div>
    </div>
@endsection
