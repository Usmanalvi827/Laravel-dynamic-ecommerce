@extends('Backend.layout.Main-Backend')

@php($hideFooter = true)

@section('title', 'General Setting')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-light rounded p-4 shadow">
                    @if (session('message'))
                        <div class="col-sm-12">
                            <div class="alert  alert-success alert-dismissible fade show" role="alert">
                                {{ session('message') }}
                            </div>
                        </div>
                    @endif
                    <h4 class="mb-4 text-primary">
                        <i class="fa fa-cogs me-2"></i> General Settings
                    </h4>

                    <form action="{{ route('admin.settings-submit') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Top Bar Notice -->
                        <div class="mb-3">
                            <label for="top_notice" class="form-label">Top Bar Message</label>
                            <input type="text" name="top_notice" class="form-control" id="top_notice"
                                placeholder="e.g. FREE SHIPPING On Orders Over $100" required>
                        </div>

                        <!-- Footer-Text-1 -->
                        <div class="mb-3">
                            <label for="ft_text_1" class="form-label">Footer Text 1</label>
                            <input type="text" name="ft_text_1" class="form-control" id="ft_text_1"
                                placeholder="Footer Text 1" required>
                        </div>

                        <!-- Footer-Text-2 -->
                        <div class="mb-3">
                            <label for="ft_text_2" class="form-label">Footer Text 2</label>
                            <input type="text" name="ft_text_2" class="form-control" id="ft_text_2"
                                placeholder="Footer Text 2" required>
                        </div>

                        <!-- Website Name -->
                        <div class="mb-3">
                            <label for="website_name" class="form-label">Website Name</label>
                            <input type="text" name="website_name" class="form-control" id="website_name"
                                placeholder="Enter your website name" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" id="email"
                                placeholder="example@domain.com" required>
                        </div>

<div class="form-group">
    <label for="address">Address</label>
    <input type="text" name="address" class="form-control" >
</div>


                        <!-- Phone -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" id="phone"
                                placeholder="+(123)123-456-7890" required>
                        </div>

                        <!-- Upload Logo -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">Website Logo</label>
                            <input type="file" name="logo" class="form-control" id="logo" accept="image/*"
                                required>
                        </div>

                        <!-- Email Logo -->
                        <div class="mb-3">
                            <label for="email_logo" class="form-label">Email Logo</label>
                            <input type="file" name="email_logo" class="form-control" id="email_logo" accept="image/*"
                                required>
                        </div>

                        <!-- Footer Text -->
                        <div class="mb-3">
                            <label for="footer_text" class="form-label">Footer Text</label>
                            <textarea name="footer_text" class="form-control" id="footer_text" rows="2"
                                placeholder="© 2024 Lorum Ipsum, All Rights Reserved" required></textarea>
                        </div>

                        <!-- Footer Card Images Upload -->
                        <div class="mb-4">
                            <label for="card_images" class="form-label">Upload Card Images (Visa, MasterCard, etc.)</label>
                            <input type="file" name="card_images" class="form-control" id="card_images"
                                accept="image/*" multiple>
                            <small class="text-muted">You can upload multiple card images.</small>
                        </div>

                        <!-- Social Media Links -->
                        <div class="mb-4">
                            <label class="form-label">Social Media Links</label>

                            <input type="url" name="facebook" class="form-control mb-2" placeholder="Facebook URL">

                            <input type="url" name="instagram" class="form-control mb-2" placeholder="Instagram URL">

                            <input type="url" name="twitter" class="form-control mb-2" placeholder="Twitter URL">

                            <input type="url" name="linkedin" class="form-control" placeholder="LinkedIn URL">
                        </div>


                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
