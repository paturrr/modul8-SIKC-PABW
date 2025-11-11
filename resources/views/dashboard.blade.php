<x-app-layout>
    <x-slot name="header">
        <div class="relative bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-800 -mx-8 -mt-8 px-8 pt-8 pb-8 overflow-hidden">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0">
                <div class="absolute top-0 left-1/4 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse"></div>
                <div class="absolute top-0 right-1/4 w-72 h-72 bg-yellow-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse animation-delay-2000"></div>
                <div class="absolute -bottom-8 left-1/3 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-pulse animation-delay-4000"></div>
            </div>

            <!-- Header Content -->
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="relative">
                            <!-- Glowing Icon Container -->
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-purple-400 rounded-2xl blur-lg opacity-75 animate-pulse"></div>
                            <div class="relative bg-gradient-to-br from-white/20 to-white/10 backdrop-blur-lg p-4 rounded-2xl border border-white/20">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-7v.01m0 13.99v.01m-7-7v.01M12 13v.01M12 17v.01M5 4v16a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H6a1 1 0 00-1 1z"/>
                                </svg>
                            </div>
                        </div>

                        <div class="ml-6">
                            <h2 class="font-black text-3xl text-white leading-tight flex items-center">
                                {{ __('File Management System') }}
                            </h2>
                            <p class="text-blue-200 mt-2 text-lg font-medium">Kelola file dan user dengan teknologi terdepan</p>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="hidden lg:flex space-x-4">
                        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center text-white">
                                <svg class="w-8 h-8 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-xs text-blue-200">Status</p>
                                    <p class="font-bold">Online</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-4 border border-white/20">
                            <div class="flex items-center text-white">
                                <svg class="w-8 h-8 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                                <div>
                                    <p class="text-xs text-blue-200">Role</p>
                                    <p class="font-bold">{{ Auth::user()->isAdmin() ? 'Admin' : 'User' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="mt-6 p-4 bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20">
                    <p class="text-white text-lg">
                        🎉 Selamat datang, <span class="font-bold text-yellow-300">{{ Auth::user()->name }}</span>!
                        <span class="text-blue-200">Mari kelola file Anda dengan sistem yang powerful dan modern.</span>
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Quick Stats Dashboard -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="group bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Files</p>
                            <p class="text-3xl font-bold">{{ $uploads->count() }}</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-2xl group-hover:bg-white/30 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="group bg-gradient-to-br from-green-500 to-emerald-600 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Storage Used</p>
                            <p class="text-3xl font-bold">{{ number_format($uploads->sum('file_size') / 1024 / 1024, 1) }}MB</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-2xl group-hover:bg-white/30 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 1.79 4 4 4h8c2.21 0 4-1.79 4-4V7c0-2.21-1.79-4-4-4H8c-2.21 0-4 1.79-4 4z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                @if(Auth::user()->isAdmin())
                <div class="group bg-gradient-to-br from-purple-500 to-pink-600 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium">Total Users</p>
                            <p class="text-3xl font-bold">{{ $users->count() }}</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-2xl group-hover:bg-white/30 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                @endif

                <div class="group bg-gradient-to-br from-orange-500 to-red-600 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-sm font-medium">Activity</p>
                            <p class="text-2xl font-bold">High</p>
                        </div>
                        <div class="bg-white/20 p-3 rounded-2xl group-hover:bg-white/30 transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 rounded-lg shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-green-800 font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-lg shadow-sm">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-red-800 font-medium">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Upload Berkas -->
            <div class="group relative bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-transparent hover:border-blue-200 transition-all duration-500 mb-8">
                <!-- Animated Background -->
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/5 via-purple-600/5 to-pink-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                <!-- Header Section -->
                <div class="relative bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="relative">
                                <!-- Glowing effect -->
                                <div class="absolute inset-0 bg-white rounded-2xl blur-sm opacity-30 animate-pulse"></div>
                                <div class="relative bg-white/20 backdrop-blur-sm p-4 rounded-2xl border border-white/30">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-6">
                                <h3 class="text-3xl font-black text-white">🚀 Upload Berkas</h3>
                                <p class="text-blue-100 text-lg mt-1">Drag & drop file Anda atau klik untuk browse</p>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <p class="text-white text-sm">Max Size</p>
                                <p class="text-white font-bold text-xl">5MB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="relative p-8">
                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <!-- File Upload Area -->
                        <div class="relative">
                            <label for="file" class="group cursor-pointer">
                                <div class="relative border-4 border-dashed border-blue-300 hover:border-blue-500 rounded-3xl p-12 bg-gradient-to-br from-blue-50/50 to-purple-50/50 hover:from-blue-100/50 hover:to-purple-100/50 transition-all duration-300 group-hover:scale-[1.02]">
                                    <!-- Upload Icon -->
                                    <div class="text-center">
                                        <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                        </div>
                                        <h4 class="text-2xl font-bold text-gray-900 mb-2">Drop file di sini</h4>
                                        <p class="text-gray-600 text-lg">atau <span class="text-blue-600 font-semibold">klik untuk browse</span></p>
                                    </div>

                                    <!-- File format info -->
                                    <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4">
                                        <div class="bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                                            <div class="text-center">
                                                <span class="text-2xl">📄</span>
                                                <p class="text-sm font-medium text-gray-700 mt-2">Documents</p>
                                                <p class="text-xs text-gray-500">PDF, DOC, TXT</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                                            <div class="text-center">
                                                <span class="text-2xl">🖼️</span>
                                                <p class="text-sm font-medium text-gray-700 mt-2">Images</p>
                                                <p class="text-xs text-gray-500">JPG, PNG, GIF</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                                            <div class="text-center">
                                                <span class="text-2xl">📦</span>
                                                <p class="text-sm font-medium text-gray-700 mt-2">Archives</p>
                                                <p class="text-xs text-gray-500">ZIP, RAR</p>
                                            </div>
                                        </div>
                                        <div class="bg-white rounded-2xl p-4 shadow-lg border border-gray-100">
                                            <div class="text-center">
                                                <span class="text-2xl">⚡</span>
                                                <p class="text-sm font-medium text-gray-700 mt-2">Fast Upload</p>
                                                <p class="text-xs text-gray-500">Max 5MB</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="file"
                                       name="file"
                                       id="file"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip,.rar"
                                       required>
                            </label>
                        </div>

                        <!-- Description -->
                        <div class="space-y-4">
                            <label for="description" class="flex items-center text-lg font-bold text-gray-900">
                                <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Deskripsi File (Opsional)
                            </label>
                            <div class="relative">
                                <textarea name="description"
                                          id="description"
                                          rows="4"
                                          class="w-full border-2 border-gray-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 rounded-2xl p-6 text-lg transition-all duration-300 bg-gradient-to-br from-white to-gray-50"
                                          placeholder="Berikan deskripsi singkat untuk file ini... ✨">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- Upload Button -->
                        <div class="flex justify-center pt-4">
                            <button type="submit"
                                    class="group relative overflow-hidden bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 hover:from-blue-700 hover:via-purple-700 hover:to-indigo-800 text-white font-black text-xl px-16 py-6 rounded-2xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300">
                                <!-- Button glow effect -->
                                <div class="absolute inset-0 bg-white opacity-20 blur-xl group-hover:opacity-30 transition-opacity"></div>
                                <span class="relative flex items-center">
                                    <svg class="w-8 h-8 mr-4 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                    🚀 UPLOAD FILE SEKARANG
                                </span>
                                <!-- Shimmer effect -->
                                <div class="absolute inset-0 -skew-x-12 bg-gradient-to-r from-transparent via-white/20 to-transparent opacity-0 group-hover:opacity-100 group-hover:animate-shimmer"></div>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar File -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 mb-8">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="relative">
                                <div class="absolute inset-0 bg-white rounded-2xl blur-sm opacity-30 animate-pulse"></div>
                                <div class="relative bg-white/20 backdrop-blur-sm p-4 rounded-2xl border border-white/30">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-6">
                                <h3 class="text-3xl font-black text-white">📁 Daftar File</h3>
                                <p class="text-green-100 text-lg mt-1">File yang telah Anda upload</p>
                            </div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="text-center">
                                <p class="text-green-100 text-sm">Total Files</p>
                                <p class="text-white font-bold text-2xl">{{ $uploads->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="p-8">
                    @if($uploads->count() > 0)
                        <div class="space-y-4">
                            @foreach($uploads as $index => $file)
                                <div class="group relative bg-gradient-to-r from-white to-gray-50 hover:from-blue-50 hover:to-purple-50 rounded-3xl p-6 border-2 border-gray-100 hover:border-blue-300 shadow-lg hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-300" style="animation-delay: {{ $index * 100 }}ms;">
                                    <!-- Background glow effect -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-blue-400/10 to-purple-400/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                                    <div class="relative flex items-center justify-between">
                                        <div class="flex items-center space-x-6">
                                            <!-- File Icon -->
                                            <div class="relative">
                                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                                    <span class="text-3xl text-white">{{ $file->file_icon ?? '📄' }}</span>
                                                </div>
                                                <!-- File type badge -->
                                                <div class="absolute -top-2 -right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full font-bold shadow-lg">
                                                    {{ strtoupper(pathinfo($file->filename, PATHINFO_EXTENSION)) }}
                                                </div>
                                            </div>

                                            <!-- File Details -->
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-xl font-bold mb-2">
                                                    <a href="{{ asset('storage/' . $file->filepath) }}"
                                                       target="_blank"
                                                       title="🔗 Klik untuk membuka file di tab baru"
                                                       class="text-gray-900 hover:text-blue-700 transition-all duration-300 underline-offset-4 hover:underline cursor-pointer relative group/link">
                                                        {{ Str::limit($file->filename, 60) }}
                                                        <!-- External link icon -->
                                                        <svg class="w-4 h-4 inline-block ml-2 opacity-0 group-hover/link:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                        </svg>
                                                    </a>
                                                </h4>
                                                @if($file->description)
                                                    <p class="text-gray-600 mb-3 bg-gray-100 rounded-xl p-3 group-hover:bg-blue-100 transition-colors">
                                                        {{ Str::limit($file->description, 120) }}
                                                    </p>
                                                @endif

                                                <!-- File Meta Info -->
                                                <div class="flex items-center space-x-6 text-sm">
                                                    <div class="flex items-center bg-blue-100 px-3 py-2 rounded-xl group-hover:bg-blue-200 transition-colors">
                                                        <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 1.79 4 4 4h8c2.21 0 4-1.79 4-4V7c0-2.21-1.79-4-4-4H8c-2.21 0-4 1.79-4 4z"/>
                                                        </svg>
                                                        <span class="font-medium text-blue-700">{{ $file->formatted_file_size ?? '0 KB' }}</span>
                                                    </div>
                                                    <div class="flex items-center bg-purple-100 px-3 py-2 rounded-xl group-hover:bg-purple-200 transition-colors">
                                                        <svg class="w-4 h-4 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span class="font-medium text-purple-700">{{ $file->created_at->format('d M Y, H:i') }}</span>
                                                    </div>
                                                    <div class="flex items-center bg-green-100 px-3 py-2 rounded-xl group-hover:bg-green-200 transition-colors">
                                                        <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                        <span class="font-medium text-green-700">{{ $file->user->name }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center space-x-3">
                                            <!-- View/Download File Button -->
                                            <a href="{{ asset('storage/' . $file->filepath) }}"
                                               target="_blank"
                                               class="group/view relative overflow-hidden bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                                <span class="relative flex items-center">
                                                    <svg class="w-5 h-5 mr-2 group-hover/view:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    👁️ View
                                                </span>
                                            </a>

                                            <!-- Download File Button -->
                                            <a href="{{ route('files.download', $file) }}"
                                               class="group/download relative overflow-hidden bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                                <span class="relative flex items-center">
                                                    <svg class="w-5 h-5 mr-2 group-hover/download:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                    💾 Download
                                                </span>
                                            </a>

                                            @if(Auth::user()->isAdmin() || $file->user_id === Auth::id())
                                                <form action="{{ route('files.destroy', $file) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            onclick="return confirm('🗑️ Yakin ingin menghapus file ini? Tindakan ini tidak dapat dibatalkan!')"
                                                            class="group/btn relative overflow-hidden bg-gradient-to-r from-red-500 to-pink-600 hover:from-red-600 hover:to-pink-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                                                        <span class="relative flex items-center">
                                                            <svg class="w-5 h-5 mr-2 group-hover/btn:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                            🗑️ Hapus
                                                        </span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-20">
                            <div class="relative mx-auto w-32 h-32 mb-8">
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-400 to-purple-600 rounded-full blur-xl opacity-50 animate-pulse"></div>
                                <div class="relative w-32 h-32 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center">
                                    <svg class="w-16 h-16 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">📂 Folder Masih Kosong</h3>
                            <p class="text-gray-500 text-lg mb-8">Belum ada file yang diupload. Mari mulai dengan mengupload file pertama Anda!</p>
                            <button onclick="document.getElementById('file').click()"
                                    class="inline-flex items-center bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                Upload File Pertama
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Daftar User (Admin Only) -->
            @if(Auth::user()->isAdmin())
                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                    <!-- Header Section -->
                    <div class="bg-gradient-to-r from-purple-600 via-pink-600 to-indigo-700 p-8">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-white rounded-2xl blur-sm opacity-30 animate-pulse"></div>
                                    <div class="relative bg-white/20 backdrop-blur-sm p-4 rounded-2xl border border-white/30">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-6">
                                    <h3 class="text-3xl font-black text-white">👥 Kelola User</h3>
                                    <p class="text-purple-100 text-lg mt-1">Management pengguna sistem</p>
                                </div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="text-center">
                                    <p class="text-purple-100 text-sm">Active Users</p>
                                    <p class="text-white font-bold text-2xl">{{ $users->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-8">
                        <div class="grid gap-6">
                            @foreach($users as $index => $user)
                                <div class="group relative bg-gradient-to-r from-white to-gray-50 hover:from-purple-50 hover:to-pink-50 rounded-3xl p-8 border-2 border-gray-100 hover:border-purple-300 shadow-lg hover:shadow-2xl transform hover:scale-[1.02] transition-all duration-500" style="animation-delay: {{ $index * 150 }}ms;">
                                    <!-- Background glow effect -->
                                    <div class="absolute inset-0 bg-gradient-to-r from-purple-400/10 to-pink-400/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                                    <div class="relative flex items-center justify-between">
                                        <div class="flex items-center space-x-6">
                                            <!-- User Avatar -->
                                            <div class="relative">
                                                <div class="w-20 h-20 bg-gradient-to-br from-purple-500 via-pink-500 to-indigo-600 rounded-full flex items-center justify-center shadow-xl group-hover:scale-110 transition-all duration-300">
                                                    <span class="text-white font-black text-2xl">
                                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                                    </span>
                                                </div>
                                                <!-- Status indicator -->
                                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 rounded-full border-4 border-white shadow-lg flex items-center justify-center">
                                                    <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                                                </div>

                                                @if($user->isAdmin())
                                                    <!-- Admin crown -->
                                                    <div class="absolute -top-2 -right-2 bg-yellow-500 rounded-full p-2 shadow-lg transform rotate-12 group-hover:rotate-0 transition-transform">
                                                        <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- User Details -->
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-4 mb-3">
                                                    <h4 class="text-2xl font-bold text-gray-900 group-hover:text-purple-700 transition-colors">
                                                        {{ $user->name }}
                                                    </h4>
                                                    @if($user->isAdmin())
                                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-gradient-to-r from-yellow-400 to-orange-500 text-black shadow-lg border-2 border-yellow-300 group-hover:scale-110 transition-transform">
                                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                            👑 ADMIN
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 border-2 border-gray-300 group-hover:bg-gray-200 transition-colors">
                                                            👤 User
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="flex items-center mb-4 bg-gray-100 rounded-xl p-3 group-hover:bg-purple-100 transition-colors">
                                                    <svg class="w-5 h-5 text-purple-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                                    </svg>
                                                    <span class="text-purple-700 font-semibold">{{ $user->email }}</span>
                                                </div>

                                                <!-- User Stats -->
                                                <div class="grid grid-cols-3 gap-4">
                                                    <div class="bg-blue-100 rounded-2xl p-4 text-center group-hover:bg-blue-200 transition-colors">
                                                        <div class="flex items-center justify-center mb-2">
                                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                        </div>
                                                        <p class="font-bold text-lg text-blue-700">{{ $user->uploads->count() }}</p>
                                                        <p class="text-xs text-blue-600 font-medium">Files</p>
                                                    </div>
                                                    <div class="bg-green-100 rounded-2xl p-4 text-center group-hover:bg-green-200 transition-colors">
                                                        <div class="flex items-center justify-center mb-2">
                                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                            </svg>
                                                        </div>
                                                        <p class="font-bold text-lg text-green-700">{{ $user->created_at->diffForHumans(null, true) }}</p>
                                                        <p class="text-xs text-green-600 font-medium">Member</p>
                                                    </div>
                                                    <div class="bg-purple-100 rounded-2xl p-4 text-center group-hover:bg-purple-200 transition-colors">
                                                        <div class="flex items-center justify-center mb-2">
                                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                            </svg>
                                                        </div>
                                                        <p class="font-bold text-lg text-purple-700">Active</p>
                                                        <p class="text-xs text-purple-600 font-medium">Status</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center space-x-3">
                                            @if($user->id !== Auth::id())
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            onclick="return confirm('🚨 PERINGATAN!\n\nYakin ingin menghapus user {{ $user->name }}?\n\n⚠️ Semua file user ini akan ikut terhapus!\n⚠️ Tindakan ini tidak dapat dibatalkan!\n\nKetik HAPUS untuk melanjutkan...')"
                                                            class="group/btn relative overflow-hidden bg-gradient-to-r from-red-500 via-pink-600 to-red-700 hover:from-red-600 hover:via-pink-700 hover:to-red-800 text-white px-6 py-3 rounded-2xl font-bold shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300">
                                                        <span class="relative flex items-center">
                                                            <svg class="w-5 h-5 mr-2 group-hover/btn:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                            🗑️ Hapus User
                                                        </span>
                                                        <!-- Danger glow -->
                                                        <div class="absolute inset-0 bg-red-400 opacity-30 blur-xl group-hover/btn:opacity-50 transition-opacity"></div>
                                                    </button>
                                                </form>
                                            @else
                                                <div class="relative">
                                                    <div class="absolute inset-0 bg-green-400 rounded-2xl blur-sm opacity-50 animate-pulse"></div>
                                                    <div class="relative flex items-center bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-2xl border-2 border-green-400 shadow-xl">
                                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span class="font-bold">✨ Akun Anda</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
