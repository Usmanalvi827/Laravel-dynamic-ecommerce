@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'Setting Update')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light rounded p-4 shadow">
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                        </div>
                    @endif

                    <h4 class="mb-4 text-primary">
                        <i class="fa fa-cogs me-2"></i> General Settings Update
                    </h4>

                    <form action="{{ route('admin.updatesettingEdit', $setting_edit->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
 <input type="hidden" name="id" value="{{ $setting_edit->id }}">


                        <!-- Top Bar Notice -->
                        <div class="mb-3">
                            <label for="top_notice" class="form-label">Top Bar Message</label>
                            <input type="text" value="{{ $setting_edit->top_notice }}" name="top_notice" class="form-control" id="top_notice" placeholder="e.g. FREE SHIPPING On Orders Over $100" required>
                        </div>

                        <!-- Footer Text 1 -->
                        <div class="mb-3">
                            <label for="ft_text_1" class="form-label">Footer Text 1</label>
                            <input type="text" value="{{ $setting_edit->ft_text_1 }}" name="ft_text_1" class="form-control" id="ft_text_1" placeholder="Footer Text 1" required>
                        </div>

                        <!-- Footer Text 2 -->
                        <div class="mb-3">
                            <label for="ft_text_2" class="form-label">Footer Text 2</label>
                            <input type="text" value="{{ $setting_edit->ft_text_2 }}" name="ft_text_2" class="form-control" id="ft_text_2" placeholder="Footer Text 2" required>
                        </div>

                        <!-- Website Name -->
                        <div class="mb-3">
                            <label for="website_name" class="form-label">Website Name</label>
                            <input type="text" value="{{ $setting_edit->website_name }}" name="website_name" class="form-control" id="website_name" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" value="{{ $setting_edit->email }}" name="email" class="form-control" id="email" required>
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" value="{{ $setting_edit->address }}" name="address" class="form-control" placeholder="Enter Your Address" required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" value="{{ $setting_edit->phone }}" name="phone" class="form-control" id="phone" required>
                        </div>

                        <!-- Website Logo -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">Website Logo</label>
                            <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
                            @if ($setting_edit->logo)
                                <img src="{{ asset('storage/' . $setting_edit->logo) }}" width="100" class="mt-2 rounded">
                            @endif
                        </div>

                        <!-- Email Logo -->
                        <div class="mb-3">
                            <label for="email_logo" class="form-label">Email Logo</label>
                            <input type="file" name="email_logo" class="form-control" id="email_logo" accept="image/*">
                            @if ($setting_edit->email_logo)
                                <img src="{{ asset('storage/' . $setting_edit->email_logo) }}" width="100" class="mt-2 rounded">
                            @endif
                        </div>

                        <!-- Footer Text -->
                        <div class="mb-3">
                            <label for="footer_text" class="form-label">Footer Text</label>
                            <textarea name="footer_text" class="form-control" id="footer_text" rows="2" required>{{ $setting_edit->footer_text }}</textarea>
                        </div>

                        <!-- Card Images -->
                        <div class="mb-4">
                            <label for="card_images" class="form-label">Upload Card Images (Visa, MasterCard, etc.)</label>
                            <input type="file" name="card_images" class="form-control" id="card_images" accept="image/*">
                            <small class="text-muted">You can upload multiple card images.</small>
                            @if ($setting_edit->card_images)
                                <img src="{{ asset('storage/' . $setting_edit->card_images) }}" width="100" class="mt-2 rounded">
                            @endif
                        </div>

                        <!-- Social Media Links -->
                        <div class="mb-4">
                            <label class="form-label">Social Media Links</label>
                            <input type="url" name="facebook" value="{{ $setting_edit->facebook }}" class="form-control mb-2" placeholder="Facebook URL">
                            <input type="url" name="instagram" value="{{ $setting_edit->instagram }}" class="form-control mb-2" placeholder="Instagram URL">
                            <input type="url" name="twitter" value="{{ $setting_edit->twitter }}" class="form-control mb-2" placeholder="Twitter URL">
                            <input type="url" name="linkedin" value="{{ $setting_edit->linkedin }}" class="form-control" placeholder="LinkedIn URL">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100">Update Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
