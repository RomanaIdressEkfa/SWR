@extends('layouts.admin')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp
<div class="py-6">
    <div class="max-w-full mx-auto ">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-2xl font-semibold text-gray-900 mb-6">Site Settings</h1>

                <form id="removeLogoForm" action="{{ route('admin.settings.remove-logo') }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

                <form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl">
                    @csrf

                    <div class="mb-8 pb-8 border-b border-gray-100">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Brand Settings</h2>
                        <div class="mb-4">
                            <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-2">Brand Name</label>
                            <input type="text" name="brand_name" id="brand_name" value="{{ old('brand_name', $brandName ?? 'SWR') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 p-2.5 transition-colors duration-200">
                            <p class="mt-2 text-sm text-gray-500">This name will appear on invoices and the admin dashboard.</p>
                        </div>
                        <div>
                            <label for="brand_logo" class="block text-sm font-medium text-gray-700 mb-2">Brand Logo</label>

                            <!-- Preview Container -->
                            <div id="logoPreviewContainer" class="mb-4 p-4 border border-gray-100 rounded-lg bg-gray-50 {{ isset($brandLogo) && $brandLogo ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between">
                                    @php
                                        $logoSrc = '';
                                        if (isset($brandLogo) && $brandLogo) {
                                            if (Str::startsWith($brandLogo, ['http', 'https', '/'])) {
                                                $logoSrc = $brandLogo;
                                            } elseif (Storage::disk('public')->exists($brandLogo)) {
                                                $logoSrc = asset('storage/' . $brandLogo);
                                            } else {
                                                $logoSrc = Storage::disk('cloudinary')->url($brandLogo);
                                            }
                                        }
                                    @endphp
                                    <img id="logoPreview" src="{{ $logoSrc }}" alt="Brand Logo" class="h-20 w-auto object-contain border border-gray-200 rounded bg-white">

                                    @if(isset($brandLogo) && $brandLogo)
                                        <button type="button" onclick="confirmDeleteLogo()" class="px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 transition-colors shadow-sm text-sm font-medium flex items-center cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Remove Logo
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <label for="brand_logo" class="flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-red-400 transition-colors cursor-pointer w-full bg-white">
                                <div class="space-y-1 text-center pointer-events-none">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <span class="relative bg-white rounded-md font-medium text-red-600 hover:text-red-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-red-500">
                                            <span>Upload a logo</span>
                                        </span>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 1MB</p>
                                </div>
                                <input type="file" name="brand_logo" id="brand_logo" accept="image/*" class="sr-only">
                            </label>
                            <p class="mt-2 text-sm text-gray-500">Recommended size: 200x200px. Max size: 1MB.</p>
                        </div>
                    </div>

                    <div class="mb-8 pb-8 border-b border-gray-100">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Shop Information</h2>
                        <div class="mb-4">
                            <label for="shop_address" class="block text-sm font-medium text-gray-700 mb-2">Shop Address</label>
                            <textarea name="shop_address" id="shop_address" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 p-2.5 transition-colors duration-200">{{ old('shop_address', $shopAddress ?? '') }}</textarea>
                            @error('shop_address') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                            <p class="mt-2 text-sm text-gray-500">This address will appear on invoices.</p>
                        </div>
                        <div class="mb-4">
                            <label for="shop_phone" class="block text-sm font-medium text-gray-700 mb-2">Shop Phone</label>
                            <input type="text" name="shop_phone" id="shop_phone" value="{{ old('shop_phone', $shopPhone ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 p-2.5 transition-colors duration-200">
                            @error('shop_phone') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                            <p class="mt-2 text-sm text-gray-500">This phone number will appear on invoices.</p>
                        </div>
                        <div class="mb-4">
                            <label for="invoice_footer_note" class="block text-sm font-medium text-gray-700 mb-2">Invoice Thanks Note</label>
                            <textarea name="invoice_footer_note" id="invoice_footer_note" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 p-2.5 transition-colors duration-200">{{ old('invoice_footer_note', $invoiceFooterNote ?? 'Thank you for shopping with us!') }}</textarea>
                            @error('invoice_footer_note') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                            <p class="mt-2 text-sm text-gray-500">This note will appear at the bottom of invoices.</p>
                        </div>
                    </div>

                    <div class="mb-8 pb-8 border-b border-gray-100">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">General Settings</h2>
                        <div>
                            <label for="limit" class="block text-sm font-medium text-gray-700 mb-2">Homepage Product Display Limit</label>
                            <select name="limit" id="limit" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 transition-colors duration-200">
                                <option value="4" {{ $limit == 4 ? 'selected' : '' }}>4 Products</option>
                                <option value="8" {{ $limit == 8 ? 'selected' : '' }}>8 Products</option>
                                <option value="12" {{ $limit == 12 ? 'selected' : '' }}>12 Products</option>
                                <option value="16" {{ $limit == 16 ? 'selected' : '' }}>16 Products</option>
                            </select>
                            @error('limit') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                            <p class="mt-2 text-sm text-gray-500">Controls how many products are shown in "Best Selling" and "Most Viewed" sections.</p>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Maintenance Mode</h2>

                        <div class="flex items-start mb-6">
                            <div class="flex items-center h-5">
                                <input id="maintenance_mode" name="maintenance_mode" value="1" type="checkbox" {{ $maintenanceMode ? 'checked' : '' }} class="focus:ring-red-500 h-4 w-4 text-red-600 border-gray-300 rounded cursor-pointer">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="maintenance_mode" class="font-medium text-gray-700 cursor-pointer">Enable Maintenance Mode</label>
                                <p class="text-gray-500">When enabled, only administrators can access the site. All other users will see a maintenance page.</p>
                            </div>
                        </div>

                        <div>
                            <label for="maintenance_facebook_link" class="block text-sm font-medium text-gray-700 mb-2">Facebook Page Link (Emergency)</label>
                            <input type="url" name="maintenance_facebook_link" id="maintenance_facebook_link" value="{{ old('maintenance_facebook_link', $facebookLink) }}" placeholder="https://facebook.com/yourpage" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500 p-2.5 transition-colors duration-200">
                            @error('maintenance_facebook_link') <span class="text-red-600 text-sm mt-1 block">{{ $message }}</span> @enderror
                            <p class="mt-2 text-sm text-gray-500">This link will be displayed on the maintenance page for users to get updates.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-red-600 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-red-700 transition-colors cursor-pointer shadow-sm">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDeleteLogo() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('removeLogoForm').submit();
            }
        });
    }

    document.getElementById('brand_logo').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.getElementById('logoPreviewContainer');
                const previewImage = document.getElementById('logoPreview');

                previewImage.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
