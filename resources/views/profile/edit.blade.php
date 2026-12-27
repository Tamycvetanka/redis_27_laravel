<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900">
                        Profile Information
                    </h2>

                    <div class="mt-6">
                        @if ($user->profile_image)
                            <img
                                src="{{ asset('storage/' . $user->profile_image) }}"
                                alt="Profile Image"
                                class="w-32 h-32 rounded-full object-cover mb-4"
                            >
                        @endif

                        <p>Name: {{ $user->name }}</p>
                        <p>Email: {{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">

                    @if (session('status') === 'avatar-updated')
                        <p class="mb-4 text-green-600">
                            Profile image updated successfully.
                        </p>
                    @endif

                    <form method="POST"
                          action="{{ route('profile.image') }}"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="profile_image"
                                   class="block text-sm font-medium text-gray-700">
                                Upload Profile Image
                            </label>

                            <input
                                type="file"
                                name="profile_image"
                                id="profile_image"
                                accept="image/*"
                                class="mt-2 block w-full text-sm text-gray-900 border border-gray-300 rounded-md"
                                required
                            >

                            <p class="mt-1 text-xs text-gray-500">
                                PNG, JPG, JPEG, WEBP or GIF (Max 4MB)
                            </p>

                            @error('profile_image')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                                Upload
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
