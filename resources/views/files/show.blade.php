<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('File Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Back Button -->
                    <div class="mb-6">
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Dashboard
                        </a>
                    </div>

                    <!-- File Information -->
                    <div class="border rounded-lg p-6 mb-6">
                        <div class="flex items-start space-x-6">
                            <div class="text-6xl">{{ $upload->file_icon }}</div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xl font-semibold text-gray-900 truncate">{{ $upload->filename }}</h3>

                                @if($upload->description)
                                    <p class="mt-2 text-gray-600">{{ $upload->description }}</p>
                                @endif

                                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="font-medium text-gray-700">File Size:</span>
                                        <span class="ml-2 text-gray-900">{{ $upload->formatted_file_size }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">File Type:</span>
                                        <span class="ml-2 text-gray-900 uppercase">{{ $upload->file_type }}</span>
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Uploaded by:</span>
                                        <span class="ml-2 text-gray-900">{{ $upload->user->name }}</span>
                                        @if($upload->user->isAdmin())
                                            <span class="ml-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Admin
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-medium text-gray-700">Upload Date:</span>
                                        <span class="ml-2 text-gray-900">{{ $upload->created_at->format('F d, Y \a\t H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Preview (if image) -->
                    @if($upload->isImage())
                        <div class="border rounded-lg p-6 mb-6">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Preview</h4>
                            <div class="flex justify-center">
                                <img src="{{ asset('storage/' . $upload->filepath) }}"
                                     alt="{{ $upload->filename }}"
                                     class="max-w-full max-h-96 rounded-lg shadow-md">
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('files.download', $upload) }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Download File
                        </a>

                        @if(!$upload->isImage())
                            <a href="{{ asset('storage/' . $upload->filepath) }}"
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Open in New Tab
                            </a>
                        @endif

                        @if(Auth::user()->isAdmin() || $upload->user_id === Auth::id())
                            <form action="{{ route('files.destroy', $upload) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this file? This action cannot be undone.')"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete File
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
